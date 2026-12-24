<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="margin: 0; padding: 0px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f3f4f6;">

<div style="width: 100%; max-width: 800px; margin: 0 auto; background-color: #ffffff; padding: 0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <div style="background-color: #4f46e5; padding:20px; color:white;">
        <table width="100%">
            <tr>
                <td style="font-size:18px;font-weight:bold;">Appointment Confirmed</td>
                <td style="text-align:right;font-size:12px;opacity:0.9;">{{ $demoData['date_display'] }}</td>
            </tr>
        </table>
    </div>

    <div style="padding:15px 15px 0 15px; font-size:12px; color:#374151;">
        A new demo session has been scheduled and assigned to you. Below are the details:
    </div>

    <div style="padding:15px;">
        <div style="border:1px solid #e5e7eb; overflow:hidden;">
            <table width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;width:35%;">Title</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;font-weight:700;">{{ $demoData['title'] }}</td>
                </tr>
                <tr style="background:#ffffff;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Date</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;">{{ $demoData['date_long'] }}</td>
                </tr>
                <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Time Slot</td>
                    <td style="padding:6px 8px;font-size:11px;color:#dc2626;font-weight:700;">{{ $demoData['slot_label'] }}</td>
                </tr>
                <tr style="background:#ffffff;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Presenter(s)</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;">{{ $demoData['presenters'] }}</td>
                </tr>
                <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Client Name</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;">{{ $demoData['client_name'] }}</td>
                </tr>
                <tr style="background:#ffffff;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Client Phone</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;">{{ $demoData['client_phone'] }}</td>
                </tr>
                <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Client Email</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;">{{ $demoData['client_email'] }}</td>
                </tr>
                <tr style="background:#ffffff;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Booked By</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;">{{ $demoData['booked_by'] }}</td>
                </tr>
                <!-- <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Meeting Link</td>
                    <td style="padding:6px 8px;font-size:11px;color:#2563eb;word-break:break-all;">
                        @if(!empty($demoData['meeting_link']))
                            <a href="{{ $demoData['meeting_link'] }}" target="_blank" style="color:#2563eb;font-weight:700;text-decoration:underline;">{{ $demoData['meeting_link'] }}</a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr> -->
                <tr style="background:#ffffff;">
                    <td style="padding:6px 8px;font-size:11px;color:#6b7280;font-weight:700;">Notes</td>
                    <td style="padding:6px 8px;font-size:11px;color:#111827;white-space:normal;">{{ $demoData['notes'] ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        @if(!empty($demoData['meeting_link']))
        <div style="text-align:center;margin-top:16px;">
            <a href="{{ $demoData['meeting_link'] }}" target="_blank" style="display:inline-block;background-color:#4f46e5;color:#ffffff;text-decoration:none;font-size:12px;font-weight:700;padding:9px 20px;border-radius:4px;">
                Join Meeting
            </a>
        </div>
        @endif
    </div>

    <div style="background:#f9fafb;padding:15px;text-align:center;font-size:10px;color:#6b7280;border-top:1px solid #e5e7eb;">
        Workorio Automated Report &bull; Demo Calendar Notification
    </div>
</div>

</body>
</html>
