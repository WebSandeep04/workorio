<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Date Wise Attendance Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; }
        .summary-box { border: 1px solid #ddd; padding: 10px; margin-bottom: 20px; }
        .summary-box table { width: 100%; border: none; }
        .summary-box th, .summary-box td { border: none; padding: 5px; text-align: left; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: center; }
        th { background-color: #f4f5f7; font-weight: bold; }
        .text-left { text-align: left; }
        .text-success { color: #10b981; }
        .text-warning { color: #f59e0b; }
        .text-danger { color: #ef4444; }
        .text-info { color: #0ea5e9; }
    </style>
</head>
<body>

<div class="header">
    <h2>Date Wise Attendance Report</h2>
    <p>Date: {{ $data['date'] }}</p>
</div>

<div class="summary-box">
    <strong>Summary:</strong>
    @php $s = $data['summary']; @endphp
    <table style="margin-top: 10px;">
        <tr>
            <td>Total Employees: {{ $s['total_users'] }}</td>
            <td>Present: <span class="text-success">{{ $s['present'] }}</span></td>
            <td>Half Day: <span class="text-warning">{{ $s['halfday'] }}</span></td>
        </tr>
        <tr>
            <td>Absent: <span class="text-danger">{{ $s['absent'] }}</span></td>
            <td>Leave: <span class="text-warning">{{ $s['leave'] }}</span></td>
            <td>Unpaid Leave: <span class="text-danger">{{ $s['unpaid_leave'] ?? 0 }}</span></td>
            <td>Holiday Working: <span class="text-info">{{ $s['holiday_working'] }}</span></td>
            <td>Sunday Working: <span class="text-info">{{ $s['sunday_working'] }}</span></td>
        </tr>
    </table>
</div>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>User</th>
            @if(!isset($hide_status) || !$hide_status)
            <th>Status</th>
            @endif
            <th>Punch In Location</th>
            <th>First In</th>
            <th>Last Out</th>
            <th>Total (H:MM)</th>
            <th>Office</th>
            <th>Field</th>
            <th>Break</th>
            <th>Late Reason</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @if(count($data['data']) > 0)
            @php
                if (!function_exists('formatH')) {
                    function formatH($decimal) {
                        $min = (int)round(floatval($decimal) * 60);
                        $h = floor($min / 60);
                        $m = $min % 60;
                        return $h . ':' . str_pad($m, 2, '0', STR_PAD_LEFT);
                    }
                }
                if (!function_exists('getPunchInLocation')) {
                    function getPunchInLocation($movements) {
                        if (empty($movements)) return '-';
                        foreach ($movements as $m) {
                            if (($m['type'] === 'Office' || $m['type'] === 'Field') && $m['action'] === 'In') {
                                $str = '';
                                if (!empty($m['latitude']) && !empty($m['longitude'])) {
                                    $link = "https://www.google.com/maps/search/?api=1&query={$m['latitude']},{$m['longitude']}";
                                    $str .= '<a href="' . $link . '" target="_blank">' . $m['latitude'] . ', ' . $m['longitude'] . '</a>';
                                }
                                if (!empty($m['place'])) {
                                    $str .= ($str ? '<br>' : '') . $m['place'];
                                }
                                return $str ?: '-';
                            }
                        }
                        return '-';
                    }
                }
            @endphp
            @foreach($data['data'] as $d)
                <tr style="{{ ($d['status'] == 'holiday' || $d['status'] == 'sunday') ? ($d['hours'] > 0 ? 'background-color: #f0fff4;' : 'background-color: #f8f9fa;') : ($d['status'] == 'absent' ? 'background-color: #fff5f5;' : '') }}">
                    <td class="text-left">{{ $d['date'] }}</td>
                    <td class="text-left"><strong>{{ $d['user']['name'] }}</strong></td>
                    @if(!isset($hide_status) || !$hide_status)
                    <td>{{ $d['status'] === 'unpaid leave' || $d['status'] === 'lwp' ? 'LWP' : ucwords($d['status']) }} {{ $d['holiday_name'] ? "({$d['holiday_name']})" : '' }}</td>
                    @endif
                    <td>{!! getPunchInLocation($d['movements']) !!}</td>
                    <td>{{ $d['first_in'] }}</td>
                    <td>{{ $d['last_out'] }}</td>
                    <td>{{ formatH($d['hours']) }}</td>
                    <td>{{ formatH($d['office_hours']) }}</td>
                    <td>{{ formatH($d['field_hours']) }}</td>
                    <td>{{ formatH($d['break_time']) }}</td>
                    <td>{{ $d['description'] ?? '-' }}</td>
                    <td>{{ $d['today_status'] ?? 'Absent' }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="10">No data found for this date.</td>
            </tr>
        @endif
    </tbody>
</table>

</body>
</html>
