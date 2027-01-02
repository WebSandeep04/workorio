<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Funnel Report - {{ $dateDisplay }}</title>
</head>
<body style="margin: 0; padding: 16px 8px; background-color: #f1f5f9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0f172a;">
    @php
        $stages = $funnelData['stages'] ?? [];
        $won = $funnelData['won'] ?? ['label' => 'Won', 'count' => 0, 'items' => []];
        $lost = $funnelData['lost'] ?? ['label' => 'Lost / No Reply', 'count' => 0, 'items' => []];
        $totals = $funnelData['totals'] ?? [
            'total_leads' => 0,
            'active_pipeline' => 0,
            'won' => 0,
            'lost' => 0,
            'deal_outcomes' => 0,
        ];
    @endphp

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 640px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
        <!-- Header -->
        <tr>
            <td style="background-color: #0f172a; padding: 18px 22px; text-align: center;">
                <div style="font-size: 16px; font-weight: 700; color: #ffffff; letter-spacing: 0.6px; text-transform: uppercase;">
                    Sales Funnel Report
                </div>
                <div style="font-size: 11px; color: #cbd5e1; margin-top: 4px;">
                    {{ $tenantName }} &bull; {{ $dateDisplay }}
                </div>
            </td>
        </tr>

        <!-- Top Summary Bar -->
        <tr>
            <td style="padding: 14px 20px 6px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: separate; border-spacing: 6px 0;">
                    <tr>
                        <td width="33%" align="center" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 6px;">
                            <div style="font-size: 10px; font-weight: 600; color: #64748b; text-transform: uppercase;">Total Leads</div>
                            <div style="font-size: 18px; font-weight: 700; color: #0f172a; margin-top: 2px;">{{ number_format($totals['total_leads']) }}</div>
                        </td>
                        <td width="33%" align="center" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: 8px 6px;">
                            <div style="font-size: 10px; font-weight: 600; color: #1d4ed8; text-transform: uppercase;">Active Funnel</div>
                            <div style="font-size: 18px; font-weight: 700; color: #1e3a8a; margin-top: 2px;">{{ number_format($totals['active_pipeline']) }}</div>
                        </td>
                        <td width="33%" align="center" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 8px 6px;">
                            <div style="font-size: 10px; font-weight: 600; color: #15803d; text-transform: uppercase;">Deals Won</div>
                            <div style="font-size: 18px; font-weight: 700; color: #166534; margin-top: 2px;">{{ number_format($totals['won']) }}</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Funnel Title -->
        <tr>
            <td style="padding: 12px 20px 6px 20px; text-align: center;">
                <div style="font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">
                    Pipeline Stages (All Company Leads)
                </div>
            </td>
        </tr>

        <!-- Visual Funnel Stages -->
        <tr>
            <td style="padding: 4px 20px 6px 20px;">
                @foreach($stages as $stage)
                    <table role="presentation" align="center" width="{{ $stage['width'] }}%" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto 4px auto; border-collapse: collapse;">
                        <tr>
                            <td style="background-color: {{ $stage['bg'] }}; border-radius: 6px; padding: 10px 14px;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="left" valign="middle" style="color: #ffffff; font-size: 12px; font-weight: 600; line-height: 1.3;">
                                            <span style="display: inline-block; width: 18px; height: 18px; line-height: 18px; text-align: center; background-color: rgba(255,255,255,0.22); border-radius: 50%; font-size: 10px; font-weight: 700; margin-right: 6px;">{{ $stage['step'] }}</span>{{ $stage['label'] }}
                                            @if(!empty($stage['sub_items']))
                                                <div style="font-size: 10px; font-weight: 400; color: #e2e8f0; margin-top: 3px; padding-left: 24px;">
                                                    @foreach($stage['sub_items'] as $sub)
                                                        {{ $sub['name'] }}: <strong>{{ number_format($sub['count']) }}</strong>@if(!$loop->last) &nbsp;&bull;&nbsp; @endif
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td align="right" valign="middle" width="68" style="padding-left: 8px;">
                                            <span style="display: inline-block; min-width: 34px; text-align: center; background-color: #ffffff; color: #0f172a; font-size: 13px; font-weight: 700; padding: 3px 10px; border-radius: 999px;">
                                                {{ number_format($stage['count']) }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                @endforeach

                <!-- Funnel Spout / DEAL -->
                <table role="presentation" align="center" width="38%" cellpadding="0" cellspacing="0" border="0" style="margin: 6px auto 0 auto; border-collapse: collapse;">
                    <tr>
                        <td align="center" style="background-color: #334155; color: #ffffff; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 8px 12px; border-radius: 6px;">
                            DEAL
                        </td>
                    </tr>
                </table>

                <!-- Split Arrows -->
                <table role="presentation" align="center" width="44%" cellpadding="0" cellspacing="0" border="0" style="margin: 2px auto 4px auto;">
                    <tr>
                        <td width="50%" align="center" style="font-size: 15px; line-height: 18px; color: #16a34a; font-weight: 700;">&#8601;</td>
                        <td width="50%" align="center" style="font-size: 15px; line-height: 18px; color: #d97706; font-weight: 700;">&#8600;</td>
                    </tr>
                </table>

                <!-- Bottom Outcomes: Won vs Lost / No Reply -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: separate; border-spacing: 8px 0;">
                    <tr>
                        <td width="42%" valign="top" align="center" style="background-color: #f0fdf4; border: 1.5px solid #22c55e; border-radius: 8px; padding: 12px 10px;">
                            <div style="font-size: 11px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 0.4px;">
                                {{ $won['label'] }}
                            </div>
                            <div style="font-size: 24px; font-weight: 800; color: #166534; margin: 4px 0;">
                                {{ number_format($won['count']) }}
                            </div>
                            @if(!empty($won['items']))
                                <div style="font-size: 10px; color: #15803d;">
                                    @foreach($won['items'] as $item)
                                        {{ $item['name'] }}@if(!$loop->last), @endif
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td width="58%" valign="top" align="center" style="background-color: #fffbeb; border: 1.5px solid #f59e0b; border-radius: 8px; padding: 12px 10px;">
                            <div style="font-size: 11px; font-weight: 700; color: #b45309; text-transform: uppercase; letter-spacing: 0.4px;">
                                {{ $lost['label'] }}
                            </div>
                            <div style="font-size: 24px; font-weight: 800; color: #92400e; margin: 4px 0;">
                                {{ number_format($lost['count']) }}
                            </div>
                            @if(!empty($lost['items']))
                                <div style="font-size: 10px; color: #78350f; line-height: 1.6; margin-top: 4px;">
                                    @foreach($lost['items'] as $item)
                                        <span style="display: inline-block; background-color: #fef3c7; border: 1px solid #fde68a; border-radius: 4px; padding: 1px 6px; margin: 2px;">
                                            {{ $item['name'] }}: <strong>{{ number_format($item['count']) }}</strong>
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 14px 20px 18px 20px; text-align: center; border-top: 1px solid #f1f5f9;">
                <div style="font-size: 10px; color: #94a3b8;">
                    Automated daily sales funnel report generated by <strong>Workorio</strong>.
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
