<?php
/**
 * Email helper using PHPMailer if available, with graceful fallback to mail().
 */
function me_send_mail(string $to, string $subject, string $html): bool {
  $env = $GLOBALS['env'] ?? [];

  // Determine From address/name with sensible fallbacks
  $fromEmail = $env['SMTP_FROM'] ?? ($env['SMTP_USER'] ?? 'no-reply@localhost');
  $fromName  = $env['SMTP_FROM_NAME'] ?? ($env['APP_NAME'] ?? 'Mind Ease');

  // Try PHPMailer (src/ is bundled in project)
  try {
    // Lazy-require PHPMailer classes if present
    $base = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;
    if (file_exists($base.'PHPMailer.php') && file_exists($base.'SMTP.php')) {
      require_once $base.'PHPMailer.php';
      require_once $base.'SMTP.php';
      require_once $base.'Exception.php';

      $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

      // Transport: SMTP if host provided; else use PHP mail()
      $smtpHost = $env['SMTP_HOST'] ?? '';
      if ($smtpHost) {
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->Port = (int)($env['SMTP_PORT'] ?? 587);
        $secure = strtolower((string)($env['SMTP_SECURE'] ?? 'tls'));
        if (in_array($secure, ['tls','ssl'], true)) {
          $mail->SMTPSecure = $secure;
        }
        $mail->SMTPAuth = !empty($env['SMTP_USER']);
        if ($mail->SMTPAuth) {
          $mail->Username = (string)$env['SMTP_USER'];
          $mail->Password = (string)($env['SMTP_PASS'] ?? '');
        }
      } else {
        $mail->isMail();
      }

      $mail->CharSet = 'UTF-8';
      $mail->setFrom($fromEmail, $fromName);
      $mail->addAddress($to);
      $mail->isHTML(true);
      $mail->Subject = $subject;
      $mail->Body    = $html;

      return $mail->send();
    }
  } catch (\Throwable $e) {
    error_log('PHPMailer error: ' . $e->getMessage());
    // fall through to native mail()
  }

  // Fallback to native mail()
  $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\n";
  $headers .= sprintf("From: %s <%s>\r\n", $fromName, $fromEmail);
  return @mail($to, $subject, $html, $headers);
}
