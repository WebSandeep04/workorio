<?php

namespace App\Http\Controllers;

use App\Mail\DemoBookingClientConfirmationMail;
use App\Mail\DemoBookingPresenterNotificationMail;
use App\Models\DemoBooking;
use App\Models\DemoEmployeeBlock;
use App\Models\DemoRescheduleRequest;
use App\Models\DemoSlot;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Tenant;
use App\Services\EmailRecipientService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DemoCalendarController extends Controller
{
    private function currentUserId()
    {
        return auth()->check() ? auth()->id() : session('user_id');
    }

    private function isAdminUser(): bool
    {
        $userId = $this->currentUserId();
        $user = $userId ? \App\Models\User::find($userId) : null;
        return $user && in_array((int) ($user->role_id ?? 0), [1, 3], true);
    }

    public function index()
    {
        $demoEmployees = Employee::demoResources()
            ->with('user:id,employee_id')
            ->orderBy('name')
            ->get(['id', 'employee_code', 'name', 'designation']);

        $isAdmin = $this->isAdminUser();
        $currentUserId = $this->currentUserId();
        $myDemoEmployee = $demoEmployees->first(fn ($emp) => optional($emp->user)->id == $currentUserId);
        $agendas = \App\Models\DemoAgenda::active()->orderBy('title')->get();

        return view('demo-calendar.index', compact(
            'demoEmployees',
            'isAdmin',
            'currentUserId',
            'myDemoEmployee',
            'agendas'
        ));
    }

    public function getDaySlots(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $demoEmployeeId = $request->input('demo_employee_id');
        $currentUserId = $this->currentUserId();
        $isAdmin = $this->isAdminUser();

        $empQuery = Employee::demoResources()->with('user:id,employee_id')->orderBy('name');
        if ($demoEmployeeId) {
            $empQuery->where('id', $demoEmployeeId);
        }
        $employees = $empQuery->get(['id', 'employee_code', 'name', 'designation']);

        $slots = DemoSlot::active()->get();

        // Approved leaves for this date
        $userIds = $employees->map(fn ($e) => optional($e->user)->id)->filter()->values();
        $onLeaveUserIds = [];
        if ($userIds->isNotEmpty()) {
            $onLeaveUserIds = LeaveRequest::whereIn('user_id', $userIds)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date)
                ->pluck('user_id')
                ->toArray();
        }

        // Bookings for this date (including multi-resource pivot)
        $empIds = $employees->pluck('id');
        $bookingsList = DemoBooking::with(['bookedBy:id,name', 'slot', 'demoEmployees:id'])
            ->whereDate('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($empIds) {
                $q->whereIn('demo_employee_id', $empIds)
                  ->orWhereHas('demoEmployees', function ($dq) use ($empIds) {
                      $dq->whereIn('employees.id', $empIds);
                  });
            })
            ->get();

        $bookings = collect();
        foreach ($bookingsList as $bk) {
            $assignedIds = $bk->demoEmployees->pluck('id')->push($bk->demo_employee_id)->filter()->unique();
            foreach ($assignedIds as $aid) {
                if (!$bookings->has($aid)) {
                    $bookings->put($aid, collect());
                }
                $bookings->get($aid)->push($bk);
            }
        }

        // Busy blocks for this date
        $blocks = DemoEmployeeBlock::whereDate('block_date', $date)
            ->whereIn('demo_employee_id', $employees->pluck('id'))
            ->get()
            ->groupBy('demo_employee_id');

        $resources = $employees->map(function ($emp) use ($slots, $onLeaveUserIds, $bookings, $blocks, $currentUserId, $isAdmin) {
            $empUserId = optional($emp->user)->id;
            $isOnLeave = $empUserId && in_array($empUserId, $onLeaveUserIds);
            $empBlocks = $blocks->get($emp->id, collect());
            $fullDayBlock = $empBlocks->firstWhere('demo_slot_id', null);
            $empBookings = $bookings->get($emp->id, collect())->keyBy('demo_slot_id');

            $slotItems = $slots->map(function ($slot) use ($isOnLeave, $fullDayBlock, $empBlocks, $empBookings, $currentUserId, $isAdmin, $empUserId) {
                if ($isOnLeave) {
                    return [
                        'slot_id' => $slot->id,
                        'label' => $slot->label,
                        'state' => 'on_leave',
                        'booking' => null,
                        'block_reason' => 'Employee on approved leave',
                    ];
                }

                $slotBlock = $fullDayBlock ?: $empBlocks->firstWhere('demo_slot_id', $slot->id);
                if ($slotBlock) {
                    return [
                        'slot_id' => $slot->id,
                        'label' => $slot->label,
                        'state' => 'busy',
                        'booking' => null,
                        'block_reason' => $slotBlock->reason ?: 'Marked busy',
                    ];
                }

                $booking = $empBookings->get($slot->id);
                if ($booking) {
                    $isMine = (int) $booking->booked_by_user_id === (int) $currentUserId;
                    $isAssigned = $empUserId && (int) $empUserId === (int) $currentUserId;
                    $canSee = $isMine || $isAdmin || $isAssigned;
                    return [
                        'slot_id' => $slot->id,
                        'label' => $slot->label,
                        'state' => $isMine ? 'booked_by_me' : 'booked',
                        'booking' => [
                            'id' => $booking->id,
                            'title' => $canSee ? $booking->title : 'Booked',
                            'client_name' => $canSee ? $booking->client_name : null,
                            'client_phone' => $canSee ? $booking->client_phone : null,
                            'source_type' => $canSee ? $booking->source_type : null,
                            'source_id' => $canSee ? $booking->source_id : null,
                            'meeting_link' => $canSee ? $booking->meeting_link : null,
                            'booked_by' => optional($booking->bookedBy)->name ?? 'User',
                            'status' => $booking->status,
                            'can_manage' => $canSee,
                        ],
                    ];
                }

                return [
                    'slot_id' => $slot->id,
                    'label' => $slot->label,
                    'state' => 'available',
                    'booking' => null,
                ];
            });

            return [
                'id' => $emp->id,
                'employee_code' => $emp->employee_code,
                'name' => $emp->name,
                'user_id' => $empUserId,
                'is_on_leave' => $isOnLeave,
                'is_full_day_busy' => (bool) $fullDayBlock,
                'slots' => $slotItems,
            ];
        });

        return response()->json([
            'success' => true,
            'date' => $date,
            'slots' => $slots,
            'resources' => $resources,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'demo_employee_id' => 'nullable|integer|exists:employees,id',
            'demo_employee_ids' => 'required_without:demo_employee_id|array|min:1',
            'demo_employee_ids.*' => 'integer|exists:employees,id',
            'booking_date' => 'required|date',
            'demo_slot_id' => 'required|integer|exists:demo_slots,id',
            'title' => 'required|string|max:255',
            'source_type' => 'nullable|string|max:100',
            'source_id' => 'nullable|integer',
            'client_name' => 'nullable|string|max:255',
            'client_phone' => 'nullable|string|max:50',
            'client_email' => 'nullable|email|max:255',
            'meeting_link' => 'required|url|max:500',
            'notes' => 'nullable|string',
        ]);

        $employeeIds = collect($validated['demo_employee_ids'] ?? [$validated['demo_employee_id']])
            ->filter()
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $demoEmployees = Employee::demoResources()->whereIn('id', $employeeIds)->get();
        if ($demoEmployees->count() !== count($employeeIds)) {
            return response()->json(['success' => false, 'message' => 'One or more selected employees are not active demo resources.'], 422);
        }

        foreach ($demoEmployees as $demoEmployee) {
            $empUserId = optional($demoEmployee->user)->id;
            if ($empUserId) {
                $onLeave = LeaveRequest::where('user_id', $empUserId)
                    ->where('status', 'approved')
                    ->whereDate('start_date', '<=', $validated['booking_date'])
                    ->whereDate('end_date', '>=', $validated['booking_date'])
                    ->exists();
                if ($onLeave) {
                    return response()->json(['success' => false, 'message' => "{$demoEmployee->name} is on approved leave on this date."], 422);
                }
            }

            $isBlocked = DemoEmployeeBlock::where('demo_employee_id', $demoEmployee->id)
                ->whereDate('block_date', $validated['booking_date'])
                ->where(function ($q) use ($validated) {
                    $q->whereNull('demo_slot_id')
                      ->orWhere('demo_slot_id', $validated['demo_slot_id']);
                })
                ->exists();
            if ($isBlocked) {
                return response()->json(['success' => false, 'message' => "This slot is marked busy by {$demoEmployee->name}."], 422);
            }
        }

        $userId = $this->currentUserId();

        $booking = DB::transaction(function () use ($validated, $userId, $employeeIds) {
            $conflict = DemoBooking::whereDate('booking_date', $validated['booking_date'])
                ->where('demo_slot_id', $validated['demo_slot_id'])
                ->where('status', '!=', 'cancelled')
                ->where(function ($q) use ($employeeIds) {
                    $q->whereIn('demo_employee_id', $employeeIds)
                      ->orWhereHas('demoEmployees', function ($dq) use ($employeeIds) {
                          $dq->whereIn('employees.id', $employeeIds);
                      });
                })
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                return null;
            }

            $created = DemoBooking::create([
                'demo_employee_id' => $employeeIds[0],
                'booked_by_user_id' => $userId,
                'demo_slot_id' => $validated['demo_slot_id'],
                'source_type' => $validated['source_type'] ?? null,
                'source_id' => $validated['source_id'] ?? null,
                'booking_date' => $validated['booking_date'],
                'client_name' => $validated['client_name'] ?? null,
                'client_phone' => $validated['client_phone'] ?? null,
                'title' => $validated['title'],
                'meeting_link' => $validated['meeting_link'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'scheduled',
            ]);

            $created->demoEmployees()->sync($employeeIds);

            return $created;
        });

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'This slot has already been booked.'], 422);
        }

        $this->sendInstantBookingEmails($booking, $validated['client_email'] ?? null);
        $this->sendInstantBookingWhatsApp($booking);

        return response()->json([
            'success' => true,
            'message' => 'Demo slot booked successfully.',
            'data' => $booking,
        ], 201);
    }

    private function sendInstantBookingWhatsApp(DemoBooking $booking): void
    {
        try {
            $templateName = \App\Models\DemoAgenda::where('title', $booking->title)
                ->value('whatsapp_template_name');
            if (empty($templateName)) {
                return;
            }
            app(\App\Services\WhatsAppService::class)->sendDemoBookingConfirmation($booking, $templateName);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Demo booking WhatsApp error: ' . $e->getMessage());
        }
    }

    private function sendInstantBookingEmails(DemoBooking $booking, ?string $clientEmail): void
    {
        try {
            $booking->load(['slot', 'bookedBy:id,name', 'demoEmployee:id,name', 'demoEmployees.user:id,employee_id,name,email']);

            $tenantId = session('tenant_id') ?: request()->header('X-Tenant-ID');
            $tenantName = $tenantId
                ? (Tenant::on('mysql')->where('id', $tenantId)->value('tenant_name') ?? config('app.name', 'Workorio'))
                : config('app.name', 'Workorio');

            $clientEmail = $clientEmail ? trim($clientEmail) : null;
            if ($clientEmail && filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
                EmailRecipientService::sendAndLog(
                    'DEMO_BOOKED_CLIENT',
                    $clientEmail,
                    new DemoBookingClientConfirmationMail($booking, $tenantName),
                    ['booking_id' => $booking->id, 'type' => 'client_confirmation']
                );
            }

            $presenterEmails = $booking->demoEmployees
                ->map(fn ($emp) => optional($emp->user)->email)
                ->filter(fn ($email) => $email && filter_var($email, FILTER_VALIDATE_EMAIL))
                ->unique()
                ->values()
                ->all();

            if (!empty($presenterEmails)) {
                EmailRecipientService::sendAndLog(
                    'DEMO_BOOKED_PRESENTER',
                    $presenterEmails,
                    new DemoBookingPresenterNotificationMail($booking, $tenantName, $clientEmail),
                    ['booking_id' => $booking->id, 'type' => 'presenter_notification']
                );
            }
        } catch (\Throwable $e) {
            Log::warning('Failed sending instant demo booking emails', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function listBookings(Request $request)
    {
        $scope = $request->input('scope', 'my');
        $currentUserId = $this->currentUserId();
        $isAdmin = $this->isAdminUser();

        $query = DemoBooking::with(['demoEmployee:id,name,employee_code', 'demoEmployees:id,name,employee_code', 'bookedBy:id,name', 'slot:id,label,start_time,end_time'])
            ->orderByDesc('booking_date')
            ->orderByDesc('id');

        if ($scope !== 'all') {
            $query->whereHas('demoEmployee.user', function ($eq) use ($currentUserId) {
                $eq->where('id', $currentUserId);
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('booking_date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        if ($request->filled('demo_employee_id')) {
            $query->where('demo_employee_id', $request->demo_employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('client_name', 'like', "%{$term}%")
                  ->orWhere('client_phone', 'like', "%{$term}%");
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            return response()->json([
                'success' => true,
                'slots' => DemoSlot::active()->get(),
                'bookings' => $query->get(),
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $query->paginate(20),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:scheduled,completed,cancelled',
            'cancel_reason' => 'required_if:status,cancelled|nullable|string|max:500',
        ]);

        $booking = DemoBooking::with('demoEmployee.user:id,employee_id')->findOrFail($id);
        $currentUserId = $this->currentUserId();
        $assignedUserId = optional(optional($booking->demoEmployee)->user)->id;

        if (!$this->isAdminUser() && (int) $booking->booked_by_user_id !== (int) $currentUserId && (int) $assignedUserId !== (int) $currentUserId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $updateData = ['status' => $validated['status']];
        if ($validated['status'] === 'cancelled') {
            $updateData['cancel_reason'] = $validated['cancel_reason'];
        }

        $booking->update($updateData);

        return response()->json(['success' => true, 'message' => 'Booking status updated.']);
    }

    public function updateMeetingLink(Request $request, $id)
    {
        $validated = $request->validate([
            'meeting_link' => 'required|url|max:500',
        ]);

        $booking = DemoBooking::with('demoEmployee.user:id,employee_id')->findOrFail($id);
        $currentUserId = $this->currentUserId();
        $assignedUserId = optional(optional($booking->demoEmployee)->user)->id;

        if (!$this->isAdminUser() && (int) $booking->booked_by_user_id !== (int) $currentUserId && (int) $assignedUserId !== (int) $currentUserId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $booking->update(['meeting_link' => $validated['meeting_link']]);

        return response()->json(['success' => true, 'message' => 'Meeting link updated.']);
    }

    public function toggleBusy(Request $request)
    {
        $validated = $request->validate([
            'demo_employee_id' => 'required|integer|exists:employees,id',
            'block_date' => 'required|date',
            'demo_slot_id' => 'nullable|integer|exists:demo_slots,id',
            'reason' => 'nullable|string|max:255',
        ]);

        $emp = Employee::demoResources()->findOrFail($validated['demo_employee_id']);
        $currentUserId = $this->currentUserId();

        if (!$this->isAdminUser() && (int) optional($emp->user)->id !== (int) $currentUserId) {
            return response()->json(['success' => false, 'message' => 'Only the demo resource or an admin can toggle busy status.'], 403);
        }

        $existing = DemoEmployeeBlock::where('demo_employee_id', $emp->id)
            ->whereDate('block_date', $validated['block_date'])
            ->when(
                !empty($validated['demo_slot_id']),
                fn ($q) => $q->where('demo_slot_id', $validated['demo_slot_id']),
                fn ($q) => $q->whereNull('demo_slot_id')
            )
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['success' => true, 'blocked' => false, 'message' => 'Busy block removed.']);
        }

        DemoEmployeeBlock::create([
            'demo_employee_id' => $emp->id,
            'block_date' => $validated['block_date'],
            'demo_slot_id' => $validated['demo_slot_id'] ?? null,
            'reason' => $validated['reason'] ?? 'Busy',
        ]);

        return response()->json(['success' => true, 'blocked' => true, 'message' => 'Marked as busy.']);
    }

    public function requestReschedule(Request $request, $id)
    {
        $validated = $request->validate([
            'new_booking_date' => 'required|date',
            'new_demo_slot_id' => 'required|integer|exists:demo_slots,id',
            'reason' => 'required|string|max:500',
        ]);

        $booking = DemoBooking::with('demoEmployee.user:id,employee_id')->findOrFail($id);
        $currentUserId = $this->currentUserId();
        $assignedUserId = optional(optional($booking->demoEmployee)->user)->id;

        if (!$this->isAdminUser() && (int) $booking->booked_by_user_id !== (int) $currentUserId && (int) $assignedUserId !== (int) $currentUserId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if ($booking->status !== 'scheduled') {
            return response()->json(['success' => false, 'message' => 'Only scheduled bookings can be rescheduled.'], 422);
        }

        $hasPending = DemoRescheduleRequest::where('demo_booking_id', $booking->id)
            ->where('status', 'pending')
            ->exists();
        if ($hasPending) {
            return response()->json(['success' => false, 'message' => 'A reschedule request is already pending for this booking.'], 422);
        }

        // Validate target slot availability
        $empUserId = optional(optional($booking->demoEmployee)->user)->id;
        if ($empUserId) {
            $onLeave = LeaveRequest::where('user_id', $empUserId)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $validated['new_booking_date'])
                ->whereDate('end_date', '>=', $validated['new_booking_date'])
                ->exists();
            if ($onLeave) {
                return response()->json(['success' => false, 'message' => 'Employee is on approved leave on the selected date.'], 422);
            }
        }

        $isBlocked = DemoEmployeeBlock::where('demo_employee_id', $booking->demo_employee_id)
            ->whereDate('block_date', $validated['new_booking_date'])
            ->where(function ($q) use ($validated) {
                $q->whereNull('demo_slot_id')->orWhere('demo_slot_id', $validated['new_demo_slot_id']);
            })
            ->exists();
        if ($isBlocked) {
            return response()->json(['success' => false, 'message' => 'Selected slot is marked busy.'], 422);
        }

        $conflict = DemoBooking::where('demo_employee_id', $booking->demo_employee_id)
            ->whereDate('booking_date', $validated['new_booking_date'])
            ->where('demo_slot_id', $validated['new_demo_slot_id'])
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $booking->id)
            ->exists();
        if ($conflict) {
            return response()->json(['success' => false, 'message' => 'Selected slot is already booked.'], 422);
        }

        $req = DemoRescheduleRequest::create([
            'demo_booking_id' => $booking->id,
            'requested_by_user_id' => $currentUserId,
            'old_booking_date' => $booking->booking_date,
            'old_demo_slot_id' => $booking->demo_slot_id,
            'new_booking_date' => $validated['new_booking_date'],
            'new_demo_slot_id' => $validated['new_demo_slot_id'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return response()->json(['success' => true, 'message' => 'Reschedule request submitted for approval.', 'data' => $req], 201);
    }

    public function approvals()
    {
        return view('demo-calendar.approvals');
    }

    public function listRescheduleRequests()
    {
        if (!$this->isAdminUser()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $requests = DemoRescheduleRequest::with([
            'booking.demoEmployee:id,name,employee_code',
            'requestedBy:id,name',
            'oldSlot:id,label',
            'newSlot:id,label',
        ])->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")->orderByDesc('id')->paginate(20);

        return response()->json(['success' => true, 'data' => $requests]);
    }

    public function approveReschedule($id)
    {
        if (!$this->isAdminUser()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $res = DB::transaction(function () use ($id) {
            $req = DemoRescheduleRequest::with('booking.demoEmployee.user:id,employee_id')->lockForUpdate()->findOrFail($id);
            if ($req->status !== 'pending') {
                return ['error' => 'Request already processed.'];
            }

            $booking = $req->booking;
            if (!$booking || $booking->status !== 'scheduled') {
                return ['error' => 'Booking is no longer scheduled.'];
            }

            $conflict = DemoBooking::where('demo_employee_id', $booking->demo_employee_id)
                ->whereDate('booking_date', $req->new_booking_date)
                ->where('demo_slot_id', $req->new_demo_slot_id)
                ->where('status', '!=', 'cancelled')
                ->where('id', '!=', $booking->id)
                ->lockForUpdate()
                ->exists();
            if ($conflict) {
                return ['error' => 'Target slot is now already booked.'];
            }

            $booking->update([
                'booking_date' => $req->new_booking_date,
                'demo_slot_id' => $req->new_demo_slot_id,
            ]);

            $req->update([
                'status' => 'approved',
                'approved_by' => $this->currentUserId(),
                'approved_at' => now(),
            ]);

            return ['ok' => true];
        });

        if (!empty($res['error'])) {
            return response()->json(['success' => false, 'message' => $res['error']], 422);
        }

        return response()->json(['success' => true, 'message' => 'Reschedule approved and booking updated.']);
    }

    public function rejectReschedule(Request $request, $id)
    {
        if (!$this->isAdminUser()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $req = DemoRescheduleRequest::findOrFail($id);
        if ($req->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Request already processed.'], 422);
        }

        $req->update([
            'status' => 'rejected',
            'approved_by' => $this->currentUserId(),
            'approved_at' => now(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        return response()->json(['success' => true, 'message' => 'Reschedule request rejected.']);
    }

    public function destroy(Request $request, $id)
    {
        $targetIds = collect($request->input('booking_ids', [$id]))
            ->map(fn ($v) => (int) $v)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($targetIds)) {
            $targetIds = [(int) $id];
        }

        $bookings = DemoBooking::whereIn('id', $targetIds)->get();

        if ($bookings->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Booking not found.'], 404);
        }

        $currentUserId = (int) $this->currentUserId();
        foreach ($bookings as $bk) {
            if ((int) $bk->booked_by_user_id !== $currentUserId) {
                return response()->json(['success' => false, 'message' => 'Only the user who created this booking can delete it.'], 403);
            }
        }

        DB::transaction(function () use ($bookings) {
            foreach ($bookings as $bk) {
                DemoRescheduleRequest::where('demo_booking_id', $bk->id)->delete();
                $bk->demoEmployees()->detach();
                $bk->delete();
            }
        });

        return response()->json(['success' => true, 'message' => 'Demo booking deleted successfully.']);
    }
}
