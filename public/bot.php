<?php
// The website helper bot: ?t=<button topic> or ?q=<typed question>, &lang=en|nl|pap. JSON answers.
require __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/bot.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$lang = in_array($_GET['lang'] ?? '', ['en', 'nl', 'pap'], true) ? $_GET['lang'] : current_lang();
$t = preg_replace('/[^a-z_]/', '', (string) ($_GET['t'] ?? ''));
$q = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 120);
// Keep it light: max 60 questions per minute per visitor
if (empty($_SESSION['bot_t']) || $_SESSION['bot_t'] < time() - 60) {
    $_SESSION['bot_t'] = time();
    $_SESSION['bot_n'] = 0;
}
if (++$_SESSION['bot_n'] > 60) {
    http_response_code(429);
    echo json_encode(['cards' => []]);
    exit;
}
try {
    if ($t === 'hello') {
        $w = bot_words($lang);
        echo json_encode(['words' => $w]);
        exit;
    }
    echo json_encode(['cards' => bot_answer($t, $q, $lang)], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('bot: ' . $e->getMessage());
    echo json_encode(['cards' => []]);
}
