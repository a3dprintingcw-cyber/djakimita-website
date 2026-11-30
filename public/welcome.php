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
<style>
*{box-sizing:border-box}body{font-family:system-ui,-apple-system,'Segoe UI',sans-serif;margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;
background:linear-gradient(180deg,rgba(11,46,13,.55),rgba(11,46,13,.85)),url(/assets/img/hero-beach.jpg) center/cover fixed}
.c{background:#fff;border-radius:28px;padding:28px 24px 26px;max-width:420px;width:100%;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,.35);position:relative;overflow:hidden}
.logo{height:46px}.kadi{height:170px;margin:4px 0 -6px;animation:pop .7s cubic-bezier(.2,1.6,.4,1) both}
.badge{display:inline-block;background:#187c19;color:#fff;border-radius:22px;padding:14px 26px 12px;margin:6px 0 10px;box-shadow:0 6px 0 #0f3d14}
.badge b{display:block;font-size:64px;line-height:1;color:#f3c234;font-weight:900}.badge span{font-weight:800;letter-spacing:1px}
h1{color:#0d3b12;margin:.35em 0 .2em;font-size:26px}p{color:#44524a;line-height:1.5;margin:.4em 0}
.steps{text-align:left;background:#f1f6ee;border-radius:16px;padding:12px 16px;margin:16px 0 4px}
.steps div{display:flex;gap:12px;align-items:center;padding:6px 0;color:#17221a;font-weight:600}
.steps i{flex:0 0 28px;height:28px;border-radius:50%;background:#187c19;color:#fff;font-style:normal;display:grid;place-items:center;font-size:14px}
.b{display:block;margin-top:16px;background:#f3c234;color:#0f3d14;text-decoration:none;padding:17px 26px;border-radius:999px;font-weight:800;font-size:18px;box-shadow:0 4px 0 #c99a12}
.l{display:inline-block;margin-top:14px;color:#187c19;font-weight:600}
.cf{position:absolute;top:-20px;font-size:22px;animation:fall 3.2s linear infinite;pointer-events:none}
@keyframes fall{to{transform:translateY(760px) rotate(540deg)}}@keyframes pop{from{transform:scale(.4);opacity:0}}
</style></head>
<body><div class="c">
<?php if ($state === 'new'): foreach ([8, 22, 38, 55, 70, 86] as $k => $x): ?><span class="cf" style="left:<?= $x ?>%;animation-delay:<?= $k * .45 ?>s"><?= ['🎉', '⭐', '🎁', '✨', '🌴', '🎉'][$k] ?></span><?php endforeach; endif; ?>
<img class="logo" src="/assets/img/logo-word.png" alt="Dj'aki mi ta!"><br>
<img class="kadi" src="/assets/img/bot/kadi.png" alt="">
<?php if ($state === 'new' || $state === 'had'): ?>
  <div class="badge"><b><?= $p ?></b><span>FREE POINTS</span></div>
  <h1><?= $state === 'new' ? 'They are yours! 🎉' : 'You already got them 😊' ?></h1>
  <p>Your <?= $p ?> points are in your account. Here is how to use them:</p>
  <div class="steps">
    <div><i>1</i>Open the Dj'aki mi ta! app</div>
    <div><i>2</i>Log in with your email</div>
    <div><i>3</i>Go to Rewards and pick something nice</div>
  </div>
<?php else: ?>
  <h1>Hmm</h1>
  <p>This link does not work. Use the button in the email you got from us, or ask us at contact@djakimita.com.</p>
<?php endif; ?>
<a class="b" href="/app/djakimita/">Open the app →</a>
<a class="l" href="/forgot-password.php">No password yet? Choose one here</a>
</div></body></html>
