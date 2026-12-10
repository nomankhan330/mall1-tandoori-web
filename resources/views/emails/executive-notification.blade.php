<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0; padding:0; background-color:#060911; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#0f172a;">
  @php
    $tone = strtolower((string) ($meta['tone'] ?? 'amber'));
    $statusText = strtoupper((string) ($meta['status'] ?? 'NOTIFICATION'));

    $tonePalette = match ($tone) {
      'emerald', 'approved' => ['bg' => '#ecfdf5', 'border' => '#10b981', 'text' => '#047857', 'pillBg' => '#059669'],
      'rose', 'rejected'    => ['bg' => '#fff1f2', 'border' => '#f43f5e', 'text' => '#be123c', 'pillBg' => '#e11d48'],
      'sky', 'overtime'     => ['bg' => '#f0f9ff', 'border' => '#0ea5e9', 'text' => '#0369a1', 'pillBg' => '#0284c7'],
      'purple'              => ['bg' => '#faf5ff', 'border' => '#a855f7', 'text' => '#6d28d9', 'pillBg' => '#7c3aed'],
      default               => ['bg' => '#fffbeb', 'border' => '#f59e0b', 'text' => '#b45309', 'pillBg' => '#d97706'],
    };

    $category = $meta['category'] ?? 'Executive Alert';
    $headline = $meta['headline'] ?? $subjectLine;
    $subtitle = $meta['subtitle'] ?? 'Automated status update from Mall1 Tandoori Command Center.';
    $details  = is_array($meta['details'] ?? null) ? $meta['details'] : [];
    $note     = $meta['note'] ?? null;
    $actionUrl = $meta['actionUrl'] ?? config('app.url', 'https://mall1-tandoori-web.vercel.app');
    $actionLabel = $meta['actionLabel'] ?? 'Open Command Center';
    $pktTime  = $meta['pktTime'] ?? now('Asia/Karachi')->format('D, d M Y • h:i A') . ' PKT';
  @endphp

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#060911; padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:620px; background-color:#ffffff; border-radius:20px; overflow:hidden; box-shadow:0 24px 60px rgba(0,0,0,0.45); border:1px solid #1e293b;">

          <!-- EXECUTIVE DARK HEADER (MATCHES PORTAL THEME) -->
          <tr>
            <td style="background:linear-gradient(135deg, #0b101d 0%, #141a2b 65%, #23140b 100%); padding:26px 28px; border-bottom:3px solid #ea580c;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td valign="middle">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td style="width:46px; height:46px; border-radius:14px; background:linear-gradient(135deg, #ea580c 0%, #d97706 100%); text-align:center; vertical-align:middle; color:#ffffff; font-weight:800; font-size:16px; letter-spacing:0.5px;">
                          M1T
                        </td>
                        <td style="padding-left:14px;">
                          <div style="font-size:19px; font-weight:800; color:#fbbf24; letter-spacing:0.6px; line-height:1.15;">
                            MALL1 TANDOORI
                          </div>
                          <div style="font-size:10px; font-weight:700; color:#cbd5e1; letter-spacing:2px; text-transform:uppercase; margin-top:3px;">
                            Executive Command Portal
                          </div>
                        </td>
                      </tr>
                    </table>
                  </td>
                  <td align="right" valign="middle">
                    <span style="display:inline-block; padding:6px 12px; border-radius:999px; background-color:rgba(245,158,11,0.16); border:1px solid rgba(245,158,11,0.45); color:#fde68a; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px;">
                      {{ $category }}
                    </span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- STATUS & HEADLINE BANNER -->
          <tr>
            <td style="padding:24px 28px 16px 28px;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:{{ $tonePalette['bg'] }}; border-left:4px solid {{ $tonePalette['border'] }}; border-radius:12px;">
                <tr>
                  <td style="padding:16px 18px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td>
                          <span style="display:inline-block; padding:4px 10px; border-radius:999px; background-color:{{ $tonePalette['pillBg'] }}; color:#ffffff; font-size:10px; font-weight:800; letter-spacing:0.8px; text-transform:uppercase;">
                            {{ $statusText }}
                          </span>
                        </td>
                        <td align="right" style="font-size:11px; font-weight:600; color:#64748b;">
                          {{ $pktTime }}
                        </td>
                      </tr>
                    </table>
                    <div style="font-size:18px; font-weight:800; color:#0f172a; margin-top:10px; line-height:1.3;">
                      {{ $headline }}
                    </div>
                    <div style="font-size:13px; color:{{ $tonePalette['text'] }}; font-weight:600; margin-top:4px; line-height:1.45;">
                      {{ $subtitle }}
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- STRUCTURED DETAILS TABLE -->
          @if(!empty($details))
          <tr>
            <td style="padding:4px 28px 16px 28px;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background-color:#f8fafc;">
                @foreach($details as $idx => $item)
                  <tr>
                    <td width="38%" style="padding:11px 14px; font-size:12px; font-weight:700; color:#475569; border-bottom:{{ $loop->last ? 'none' : '1px solid #e2e8f0' }}; background-color:#f1f5f9;">
                      {{ $item['label'] ?? '' }}
                    </td>
                    <td style="padding:11px 14px; font-size:13px; font-weight:700; color:#0f172a; border-bottom:{{ $loop->last ? 'none' : '1px solid #e2e8f0' }}; background-color:#ffffff;">
                      {{ $item['value'] ?? '-' }}
                    </td>
                  </tr>
                @endforeach
              </table>
            </td>
          </tr>
          @endif

          <!-- REMARKS / MESSAGE BODY -->
          @if(!empty($note) || (empty($details) && !empty($plainBody)))
          <tr>
            <td style="padding:0 28px 18px 28px;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">
                <tr>
                  <td style="padding:14px 16px;">
                    <div style="font-size:11px; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:0.7px; margin-bottom:6px;">
                      {{ !empty($note) ? 'Remarks / Reason' : 'Message Details' }}
                    </div>
                    <div style="font-size:13px; color:#1e293b; line-height:1.55; white-space:pre-line;">{{ $note ?: $plainBody }}</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          @endif

          <!-- CTA BUTTON -->
          <tr>
            <td align="center" style="padding:6px 28px 26px 28px;">
              <a href="{{ $actionUrl }}" target="_blank" rel="noopener noreferrer"
                style="display:inline-block; padding:13px 28px; border-radius:12px; background:linear-gradient(135deg, #ea580c 0%, #d97706 100%); color:#ffffff; font-size:13px; font-weight:800; text-decoration:none; letter-spacing:0.3px; box-shadow:0 8px 20px rgba(234,88,12,0.28);">
                {{ $actionLabel }} &rarr;
              </a>
            </td>
          </tr>

          <!-- FOOTER -->
          <tr>
            <td style="background-color:#0f172a; padding:16px 28px; text-align:center;">
              <div style="font-size:12px; font-weight:700; color:#fbbf24;">
                Mall1 Tandoori • Executive Staff, Attendance &amp; Leave System
              </div>
              <div style="font-size:11px; color:#94a3b8; margin-top:4px;">
                This is an automated notification synced with your live cloud database.
              </div>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
