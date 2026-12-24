<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Today's Demo Schedule - {{ $dateDisplay }}</title>
    <style>
        .email-container {
            max-width: 800px;
            margin: 0 auto;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1a1a1a;
            padding: 5px;
        }

        .header {
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header p {
            margin: 2px 0 0 0;
            color: #666;
            font-size: 9px;
            text-transform: uppercase;
        }

        .summary-section {
            margin-bottom: 20px;
        }

        .summary-title, .details-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #000;
            border-left: 3px solid #000;
            padding: 0 5px;
            margin-bottom: 8px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th {
            text-align: left;
            background-color: #f4f4f4;
            border: 1px solid #ddd;
            padding: 2px 4px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #444;
        }

        td {
            border: 1px solid #eee;
            padding: 1px 4px;
            font-size: 9px;
            color: #333;
            vertical-align: top;
        }

        .count-badge {
            font-weight: 700;
            font-size: 9px;
        }

        .user-section {
            margin-top: 15px;
            border: 1px solid #eee;
            padding: 0;
        }

        .user-header {
            background: #f8f9fa;
            padding: 2px 5px;
            margin: 0;
            font-size: 10px;
            font-weight: 700;
            border-bottom: 1px solid #eee;
        }

        .date-header {
            background: #fff;
            color: #666;
            padding: 2px 5px;
            margin: 0;
            font-size: 9px;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }

        .status-badge {
            font-weight: 700;
            font-size: 8px;
            text-transform: uppercase;
        }

        .status-scheduled { color: #1e7e34; }

        .meeting-link {
            color: #000;
            font-weight: 700;
            text-decoration: underline;
        }

        .footer {
            margin-top: 20px;
            border-top: 1px solid #eee;
            padding-top: 10px;
            font-size: 9px;
            color: #888;
        }

        .contact-info {
            margin-top: 5px;
            line-height: 1.4;
        }

        @media (max-width: 600px) {
            .email-container { padding: 2px; }
            td, th { padding: 1px 2px; font-size: 8px; }
        }
    </style>
</head>
<body>
    <div class='email-container'>
        <div class='header'>
            <h1>Today's Demo Schedule</h1>
            <p>Daily Assigned Demo Summary - {{ $dateDisplay }}</p>
        </div>

        <div class='summary-section'>
            <h2 class='summary-title'>Demo Summary - {{ $dateDisplay }} ({{ $demos->count() }} Total)</h2>
            <div class='table-container'>
                @php
                    $presenterCounts = [];
                    foreach ($demos as $demo) {
                        $names = $demo->demoEmployees->pluck('name')->filter()->unique();
                        if ($names->isEmpty() && $demo->demoEmployee && $demo->demoEmployee->name) {
                            $names = collect([$demo->demoEmployee->name]);
                        }
                        if ($names->isEmpty()) {
                            $names = collect(['Unassigned']);
                        }
                        foreach ($names as $pName) {
                            $presenterCounts[$pName] = ($presenterCounts[$pName] ?? 0) + 1;
                        }
                    }
                    ksort($presenterCounts);
                @endphp
                <table class='summary-table'>
                    <thead>
                        <tr>
                            <th>Presenter</th>
                            <th style='text-align: center; width: 140px;'>Scheduled Demos Today</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($presenterCounts as $presenterName => $count)
                            <tr>
                                <td><strong>{{ $presenterName }}</strong></td>
                                <td style='text-align: center;'><span class='count-badge'>{{ $count }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class='user-section'>
            <h3 class='user-header'>TENANT: {{ $tenantName }}</h3>
            <h4 class='date-header'>DATE: {{ $dateDisplay }}</h4>
            <div class='table-container'>
                <table class='details-table'>
                    <thead>
                        <tr>
                            <th style='width: 4%;'>#</th>
                            <th style='width: 14%;'>Slot / Time</th>
                            <th style='width: 22%;'>Demo Title</th>
                            <th style='width: 14%;'>Presenter(s)</th>
                            <th style='width: 14%;'>Client</th>
                            <th style='width: 11%;'>Phone</th>
                            <th style='width: 10%;'>Booked By</th>
                            <th style='width: 11%;'>Meeting Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($demos as $index => $demo)
                            @php
                                $slotLabel = $demo->slot ? $demo->slot->label : '-';
                                $presenters = $demo->demoEmployees->pluck('name')->filter()->unique()->values();
                                if ($presenters->isEmpty() && $demo->demoEmployee && $demo->demoEmployee->name) {
                                    $presenters = collect([$demo->demoEmployee->name]);
                                }
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style='white-space: nowrap;'><strong>{{ $slotLabel }}</strong></td>
                                <td>
                                    <strong>{{ $demo->title }}</strong>
                                    @if(!empty($demo->notes))
                                        <br><span style='color:#666;'>Notes: {{ $demo->notes }}</span>
                                    @endif
                                </td>
                                <td>{{ $presenters->isNotEmpty() ? $presenters->implode(', ') : '-' }}</td>
                                <td>{{ $demo->client_name ?: '-' }}</td>
                                <td>{{ $demo->client_phone ?: '-' }}</td>
                                <td>{{ $demo->bookedBy ? $demo->bookedBy->name : '-' }}</td>
                                <td>
                                    @if(!empty($demo->meeting_link))
                                        <a href='{{ $demo->meeting_link }}' target='_blank' class='meeting-link'>Join Link</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan='8' style='text-align:center; padding:10px;'>No demos scheduled for today.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class='footer'>
            <p><strong>Best Regards,</strong><br>HR Team - {{ $tenantName }}</p>
            <div class='contact-info'>
                <strong>System:</strong> Workorio Demo Calendar
            </div>
        </div>
    </div>
</body>
</html>
