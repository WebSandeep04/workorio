<?php

namespace App\Http\Controllers;

use App\Models\DemoAgenda;
use Illuminate\Http\Request;

class DemoAgendaController extends Controller
{
    public function index()
    {
        return view('demo-agendas.index');
    }

    public function list(Request $request)
    {
        $query = DemoAgenda::orderByDesc('id');

        if ($request->filled('search')) {
            $s = '%' . trim($request->search) . '%';
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', $s)
                  ->orWhere('description', 'like', $s);
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $agenda = DemoAgenda::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Title / Agenda created successfully.',
            'data' => $agenda,
        ]);
    }

    public function update(Request $request, $id)
    {
        $agenda = DemoAgenda::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $agenda->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Title / Agenda updated successfully.',
            'data' => $agenda,
        ]);
    }

    public function destroy($id)
    {
        $agenda = DemoAgenda::findOrFail($id);
        $agenda->delete();

        return response()->json([
            'success' => true,
            'message' => 'Title / Agenda deleted successfully.',
        ]);
    }
}
