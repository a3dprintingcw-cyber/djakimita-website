<?php
// Button in the "free points" email: adds the welcome points once and sends the customer to the app.
require __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/welcome.php';
header('X-Robots-Tag: noindex');
$cid = (int) ($_GET['c'] ?? 0);
$t = (string) ($_GET['t'] ?? '');
$p = welcome_points();
$state = 'bad';
if ($cid === 0 && $t === 'preview') {
    $state = 'new';
} elseif ($cid > 0 && hash_equals(welcome_sig($cid), $t)) {
    $st = db()->prepare("SELECT id FROM clients WHERE id = :i AND email NOT LIKE '%@deleted.invalid'");
    $st->execute(['i' => $cid]);
    if ($st->fetchColumn()) {
        $state = pts_add(db(), $cid, $p, 'welcome', (string) $cid, 'Welcome gift: new Dj\'aki mi ta!') ? 'new' : 'had';
    }
}
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title><?= $p ?> free points · Dj'aki mi ta!</title>
<style>body{font-family:system-ui,-apple-system,sans-serif;background:#f1f6ee;margin:0;display:flex;min-height:100vh;align-items:center;justify-content:center;padding:20px}
.c{background:#fff;border-radius:24px;padding:32px 26px;max-width:400px;text-align:center;box-shadow:0 6px 24px rgba(0,0,0,.08)}h1{color:#0d3b12;margin:.3em 0}p{color:#44524a;line-height:1.5}
.b{display:block;margin-top:14px;background:#187c19;color:#fff;text-decoration:none;padding:15px 26px;border-radius:999px;font-weight:700;font-size:17px}
.l{display:inline-block;margin-top:14px;color:#187c19;font-weight:600}img{height:150px}</style></head>
<body><div class="c">
<img src="/assets/img/bot/kadi.png" alt="">
<?php if ($state === 'new'): ?>
  <h1>🎉 <?= $p ?> points for you!</h1>
  <p>They are in your account now. Open the app and log in with your email to see them and swap them for rewards.</p>
<?php elseif ($state === 'had'): ?>
  <h1>You already got them 😊</h1>
  <p>Your <?= $p ?> free points are in your account. Open the app and log in to use them.</p>
<?php else: ?>
  <h1>Hmm</h1>
  <p>This link does not work. Use the button in the email you got from us, or ask us at contact@djakimita.com.</p>
<?php endif; ?>
<a class="b" href="/app/djakimita/">Open the Dj'aki mi ta! app</a>
<a class="l" href="/forgot-password.php">No password yet? Choose one here</a>
</div></body></html>
