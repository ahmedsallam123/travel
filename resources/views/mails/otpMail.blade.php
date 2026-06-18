<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>OTP</title>
</head>
<body style="margin:0;padding:0;background:#f7fbff;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
  @php
    // $message جاية من الـ Mailable عندك
    $otp = is_array($message) ? ($message['otp'] ?? ($message['code'] ?? '')) : (string) $message;
    $appName = is_array($message) ? ($message['app'] ?? 'Travel Club') : 'Travel Club';
    $expires = is_array($message) ? ($message['expires'] ?? null) : null;
  @endphp

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7fbff;padding:24px 12px;">
    <tr>
      <td align="center">

        <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,.08);">
          <!-- Header -->
          <tr>
            <td style="padding:22px 22px 18px;background:linear-gradient(135deg,#A1DAF8 0%, #CDEBFB 60%, #FFE58F 100%);">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="vertical-align:middle;">
                    <div style="display:flex;align-items:center;gap:12px;">
                      <img src="{{ asset('images/logo.png') }}" alt="{{ $appName }}" width="44" height="44" style="display:block;border-radius:12px;background:#ffffff;padding:6px;">
                      <div>
                        <div style="font-size:16px;font-weight:700;line-height:1.2;">{{ $appName }}</div>
                        <div style="font-size:12px;opacity:.8;line-height:1.2;">Verification Code</div>
                      </div>
                    </div>
                  </td>
                  <td align="right" style="vertical-align:middle;">
                    <span style="display:inline-block;background:#FFCC25;color:#1f2937;font-weight:700;font-size:12px;padding:8px 10px;border-radius:999px;">
                      OTP
                    </span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:22px;">
              <h1 style="margin:0 0 10px;font-size:20px;line-height:1.3;">Confirm your email</h1>
              <p style="margin:0 0 16px;font-size:14px;line-height:1.7;color:#334155;">
                Use the code below to complete your sign-in / verification. If you didn’t request this, ignore this email.
              </p>

              <!-- OTP Box -->
              <div style="background:#f8fcff;border:1px solid rgba(161,218,248,.9);border-radius:14px;padding:18px;text-align:center;">
                <div style="font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#475569;margin-bottom:10px;">
                  Your OTP Code
                </div>
                <div style="font-size:34px;font-weight:800;letter-spacing:10px;color:#0f172a;">
                  {{ $otp }}
                </div>

                @if($expires)
                  <div style="margin-top:10px;font-size:12px;color:#64748b;">
                    Expires in <strong style="color:#0f172a;">{{ $expires }}</strong>
                  </div>
                @endif
              </div>

              <!-- Note -->
              <div style="margin-top:14px;font-size:12px;line-height:1.6;color:#64748b;">
                Tip: Don’t share this code with anyone.
              </div>

              <hr style="border:none;border-top:1px solid #e2e8f0;margin:18px 0;">

              <p style="margin:0;font-size:12px;line-height:1.6;color:#64748b;">
                If the code doesn’t work, request a new one and try again.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="padding:16px 22px;background:#ffffff;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="font-size:12px;color:#94a3b8;">
                    © {{ date('Y') }} {{ $appName }}. All rights reserved.
                  </td>
                  <td align="right" style="font-size:12px;color:#94a3b8;">
                    <span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#A1DAF8;vertical-align:middle;"></span>
                    <span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#FFCC25;vertical-align:middle;margin-left:6px;"></span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>
</body>
</html>
