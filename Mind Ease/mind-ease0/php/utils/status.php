<?php
function counselor_is_online(int $cid): bool {
  $pdo = $GLOBALS['pdo'];
  $st = $pdo->prepare("SELECT is_online, TIMESTAMPDIFF(MINUTE, COALESCE(last_active, NOW()), NOW()) AS mins FROM users WHERE id=? AND role='counselor'");
  $st->execute([$cid]);
  $r = $st->fetch(PDO::FETCH_ASSOC);
  return $r && (int)$r['is_online']===1 && (int)$r['mins'] <= 5;
}

function student_is_online(int $sid): bool {
  $pdo = $GLOBALS['pdo'];
  $st = $pdo->prepare("SELECT is_online, TIMESTAMPDIFF(MINUTE, COALESCE(last_active, NOW()), NOW()) AS mins FROM users WHERE id=? AND role='student'");
  $st->execute([$sid]);
  $r = $st->fetch(PDO::FETCH_ASSOC);
  return $r && (int)$r['is_online']===1 && (int)$r['mins'] <= 3;
}
