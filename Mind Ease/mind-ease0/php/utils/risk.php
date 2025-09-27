<?php
function risk_detect(string $text): array {
  $low = mb_strtolower($text, 'UTF-8');
  $patterns = [
    'suicide','kill myself','self harm','self-harm','hurt myself','overdose','abuse','rape','assault','drug','drugs','knife','die','death',
    'ස්වයං','ස්වයං විනාශ','සුයිසයිඩ්','මරණය','ඝාතන','මාරු වෙන්න','නැති වෙන්න'
  ];
  foreach ($patterns as $p) { if (mb_strpos($low, $p) !== false) return ['flag'=>true,'term'=>$p]; }
  return ['flag'=>false,'term'=>null];
}

function risk_log_and_alert(int $userId, ?int $messageId, string $reason, string $original, int $counselorId) {
  try {
    $pdo = $GLOBALS['pdo'];
    $st = $pdo->prepare("INSERT INTO ai_flags (user_id, message_id, reason, original_text) VALUES (?, ?, ?, ?)");
    $st->execute([$userId, $messageId, $reason, $original]);

    $s = $pdo->prepare("SELECT email,name FROM users WHERE id = ?");
    $s->execute([$counselorId]);
    $c = $s->fetch();
    if ($c && !empty($c['email'])) {
      $subject = '⚠️ Urgent: Safety alert — Mind Ease';
      $html = "<p>A message was flagged as high risk.</p><p><strong>Reason:</strong> ".htmlspecialchars($reason)."</p><p><strong>Content:</strong><br>".nl2br(htmlspecialchars($original))."</p>";
      me_send_mail($c['email'], $subject, $html);
    }
  } catch (\Throwable $e) {
    error_log('risk_log_and_alert error: '.$e->getMessage());
  }
}
