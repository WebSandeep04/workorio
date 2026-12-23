<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Daily Tele-Calling Report - {{ $dateDisplay }}</title>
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
        }

        .count-badge {
            font-weight: 700;
            font-size: 9px;
        }

        .status-connected { color: #1e7e34; font-weight: 700; }
        .status-not-connected { color: #bd2130; font-weight: 700; }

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
            <h1>Daily Tele-Calling Report</h1>
            <p>Call Attempts Summary ({{ $tenantName }}) - {{ $dateDisplay }}</p>
        </div>

        <div class='summary-section'>
            <h2 class='summary-title'>Overall Summary - {{ $dateDisplay }}</h2>
            <div class='table-container'>
                <table>
                    <thead>
                        <tr>
                            <th style='text-align: center;'>Total Calls</th>
                            <th style='text-align: center;'>Connected</th>
                            <th style='text-align: center;'>Not Connected</th>
                            <th style='text-align: center;'>Connect Rate</th>
                            <th style='text-align: center;'>Unique Contacts</th>
                            <th style='text-align: center;'>Total Talk Time</th>
                            <th style='text-align: center;'>Avg Talk Time</th>
                            <th style='text-align: center;'>Verified</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style='text-align: center;'><span class='count-badge'>{{ $summary['total_calls'] ?? 0 }}</span></td>
                            <td style='text-align: center;'><span class='status-connected'>{{ $summary['connected_calls'] ?? 0 }}</span></td>
                            <td style='text-align: center;'><span class='status-not-connected'>{{ $summary['not_connected_calls'] ?? 0 }}</span></td>
                            <td style='text-align: center;'><strong>{{ $summary['connect_rate'] ?? 0 }}%</strong></td>
                            <td style='text-align: center;'>{{ $summary['unique_contacts'] ?? 0 }}</td>
                            <td style='text-align: center;'>{{ $summary['total_duration_formatted'] ?? '0s' }}</td>
                            <td style='text-align: center;'>{{ $summary['avg_duration_formatted'] ?? '0s' }}</td>
                            <td style='text-align: center;'>{{ $summary['verified_calls'] ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @php $sb = $summary['status_breakdown'] ?? []; @endphp
        <!-- <div class='summary-section'>
            <h2 class='summary-title'>Lifecycle Status Breakdown</h2>
            <div class='table-container'>
                <table>
                    <thead>
                        <tr>
                            <th style='text-align: center;'>Active</th>
                            <th style='text-align: center;'>Disconnected</th>
                            <th style='text-align: center;'>Unanswered</th>
                            <th style='text-align: center;'>Failed</th>
                            <th style='text-align: center;'>Dialing</th>
                            <th style='text-align: center;'>Initiated</th>
                            <th style='text-align: center;'>Unknown</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style='text-align: center;'>{{ $sb['active'] ?? 0 }}</td>
                            <td style='text-align: center;'>{{ $sb['disconnected'] ?? 0 }}</td>
                            <td style='text-align: center;'>{{ $sb['unanswered'] ?? 0 }}</td>
                            <td style='text-align: center;'>{{ $sb['failed'] ?? 0 }}</td>
                            <td style='text-align: center;'>{{ $sb['dialing'] ?? 0 }}</td>
                            <td style='text-align: center;'>{{ $sb['initiated'] ?? 0 }}</td>
                            <td style='text-align: center;'>{{ $sb['unknown'] ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div> -->

        <div class='summary-section'>
            <h2 class='details-title'>Agent-Wise Call Breakdown</h2>
            <div class='table-container'>
                <table>
                    <thead>
                        <tr>
                            <th style='width: 5%;'>#</th>
                            <th style='width: 23%;'>Agent</th>
                            <th style='text-align: center;'>Total Calls</th>
                            <th style='text-align: center;'>Connected</th>
                            <th style='text-align: center;'>Not Connected</th>
                            <th style='text-align: center;'>Connect Rate</th>
                            <th style='text-align: center;'>Unique Contacts</th>
                            <th style='text-align: center;'>Total Talk Time</th>
                            <th style='text-align: center;'>Avg Talk Time</th>
                            <th style='text-align: center;'>Verified</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($userSummary as $idx => $agent)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong>{{ $agent['user_name'] }}</strong></td>
                                <td style='text-align: center;'><strong>{{ $agent['total_calls'] }}</strong></td>
                                <td style='text-align: center;'><span class='status-connected'>{{ $agent['connected_calls'] }}</span></td>
                                <td style='text-align: center;'><span class='status-not-connected'>{{ $agent['not_connected_calls'] }}</span></td>
                                <td style='text-align: center;'>{{ $agent['connect_rate'] }}%</td>
                                <td style='text-align: center;'>{{ $agent['unique_contacts'] }}</td>
                                <td style='text-align: center;'>{{ $agent['total_duration_formatted'] }}</td>
                                <td style='text-align: center;'>{{ $agent['avg_duration_formatted'] }}</td>
                                <td style='text-align: center;'>{{ $agent['verified_calls'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan='10' style='text-align:center; padding:10px;'>No calling attempts recorded for this date.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class='footer'>
            <p><strong>Best Regards,</strong><br>HR Team - {{ $tenantName }}</p>
            <div class='contact-info'>
                <strong>System:</strong> Workorio Tele-Calling Report (calling_call_attempts)
            </div>
        </div>
    </div>
</body>
</html>
