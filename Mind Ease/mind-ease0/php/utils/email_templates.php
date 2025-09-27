<?php
/**
 * HTML email templates.
 */
function me_counselor_new_message_email(string $appName, string $counselorName, string $senderName, string $dashboardUrl): string {
  $safeApp = htmlspecialchars($appName, ENT_QUOTES, 'UTF-8');
  $safeCounselor = htmlspecialchars($counselorName, ENT_QUOTES, 'UTF-8');
  $safeSender = htmlspecialchars($senderName, ENT_QUOTES, 'UTF-8');
  $safeUrl = htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8');
  $year = date('Y');

  // Simple, resilient HTML email (no external CSS) matching the provided style
  return <<<HTML
<!doctype html>
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{$safeApp} Notification</title>
    <style>
      /* Basic resets for email clients */
      body { margin:0; padding:0; background:#f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color:#111827; }
      a { color: inherit; }
      .container { max-width:600px; margin:0 auto; padding:24px; }
      .card { background:#ffffff; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.06); overflow:hidden; }
      .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding:24px; text-align:center; color:#ffffff; }
      .header h1 { margin:0; font-size:20px; font-weight:700; }
      .sub { font-size:12px; opacity:0.9; margin-top:6px; }
      .content { padding:24px; font-size:15px; line-height:1.6; }
      .content h2 { font-size:18px; margin:0 0 12px 0; }
      .button { display:inline-block; background:#6366f1; color:#ffffff !important; text-decoration:none; padding:12px 18px; border-radius:8px; font-weight:600; margin:12px 0; }
      .muted { color:#6b7280; font-size:12px; margin-top:16px; }
      .footer { text-align:center; color:#9ca3af; font-size:12px; padding:16px; }
      .btn-wrap { text-align:center; margin-top:12px; }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="card">
        <div class="header">
          <h1>{$safeApp}</h1>
          <div class="sub">Counselor Dashboard Notification</div>
        </div>
        <div class="content">
          <h2>Hello {$safeCounselor},</h2>
          <p>You have received a new message from a student ({$safeSender}) in the counseling platform.</p>
          <p>Please log in to your counselor dashboard to view and respond to the message.</p>
          <div class="btn-wrap">
            <a class="button" href="{$safeUrl}" target="_blank" rel="noopener">Go to Counselor Dashboard</a>
          </div>
          <p class="muted"><strong>Important:</strong> Timely responses help provide better support to students in need.</p>
          <p class="muted">This is an automated notification. Please do not reply to this email.</p>
        </div>
        <div class="footer">
          &copy; {$year} {$safeApp}. All rights reserved.
        </div>
      </div>
    </div>
  </body>
</html>
HTML;
}
