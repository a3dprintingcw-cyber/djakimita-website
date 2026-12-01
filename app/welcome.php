<?php
// "100 free points" email for existing customers at launch. Each email has a personal button;
// opening it adds the points once (points_ledger kind 'welcome', ref = customer id).
require_once __DIR__ . '/points.php';

const WELCOME_POINTS_DEFAULT = 100;

function welcome_points(): int
{
    return max(1, (int) setting('welcome_points', (string) WELCOME_POINTS_DEFAULT));
}

function welcome_sig(int $clientId): string
{
    return substr(hash_hmac('sha256', 'welcome|' . $clientId, (string) config('app_secret')), 0, 20);
}

function welcome_link(int $clientId): string
{
    return rtrim((string) config('base_url'), '/') . '/welcome.php?c=' . $clientId . '&t=' . welcome_sig($clientId);
}

/** One row per email address: the oldest customer id with that email. Leaves out blocked, deleted and test (margin) addresses. */
function welcome_recipients(PDO $db): array
{
    $rows = $db->query("SELECT MIN(c.id) id, LOWER(TRIM(c.email)) email, SUBSTRING_INDEX(TRIM(MIN(c.username)), ' ', 1) first,
                              MAX(EXISTS(SELECT 1 FROM clients_package p WHERE p.users_id = c.id AND p.expire >= CURDATE())) active
                       FROM clients c
                       WHERE c.active = 1 AND c.email LIKE '%_@_%._%' AND c.email NOT LIKE '%@deleted.invalid' AND LOWER(c.email) NOT LIKE '%margin%'
                       GROUP BY LOWER(TRIM(c.email)) ORDER BY id")->fetchAll();
    // Brevo refuses the whole batch for one broken address, so leave those out
    return array_values(array_filter($rows, fn($r) => filter_var($r['email'], FILTER_VALIDATE_EMAIL) && !preg_match('/[^\x21-\x7e]/', $r['email'])));
}

function welcome_until(): string
{
    return (string) setting('welcome_renew_until', '2026-12-31');
}

function welcome_renew_link(int $clientId): string
{
    return rtrim((string) config('base_url'), '/') . '/checkout.php?w=' . $clientId . '.' . welcome_sig($clientId);
}

/** $renew: customer without an active account (points only after renewing). */
function welcome_subject(bool $renew = false): string
{
    return $renew
        ? '🎁 Renew your Dj\'aki mi ta! account and get ' . welcome_points() . ' bonus points'
        : '🎁 ' . welcome_points() . " free points for you: the new Dj'aki mi ta! is here";
}

/** The email. {{params.name}} and {{params.link}} are filled in by Brevo for each customer. Tables + inline styles, so it looks right in Gmail, Outlook and phones. */
function welcome_html(string $name = '{{params.name}}', string $link = '{{params.link}}', bool $renew = false): string
{
    $p = welcome_points();
    $until = date('j F', strtotime(welcome_until()));
    $b = rtrim((string) config('base_url'), '/');
    $font = "font-family:'Helvetica Neue',Arial,Helvetica,sans-serif";
    $btn = fn(string $txt) => '<table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center"><tr><td style="border-radius:999px;background:#f3c234;box-shadow:0 4px 0 #c99a12">'
        . '<a href="' . $link . '" style="display:inline-block;padding:18px 36px;' . $font . ';font-size:19px;font-weight:800;color:#0f3d14;text-decoration:none;border-radius:999px">' . $txt . '</a></td></tr></table>';
    $row = fn(string $icon, string $title, string $text) => '<tr><td width="54" valign="top" style="padding:10px 0;font-size:30px;line-height:1">' . $icon . '</td>'
        . '<td valign="top" style="padding:10px 0;' . $font . ';color:#17221a"><b style="font-size:16px">' . $title . '</b><br><span style="font-size:14.5px;color:#4f5d52;line-height:1.5">' . $text . '</span></td></tr>';
    return '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>'
        . '<body style="margin:0;padding:0;background:#eef4ea">'
        . '<div style="display:none;max-height:0;overflow:hidden">' . ($renew ? 'Renew before ' . $until . ' and get ' . $p . ' bonus points in the new Dj\'aki mi ta! app.' : 'Your ' . $p . ' free points are waiting. Tap to claim them in the new Dj\'aki mi ta! app.') . '</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef4ea"><tr><td align="center" style="padding:20px 10px">'
        . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:22px;overflow:hidden">'
        // logo
        . '<tr><td align="center" style="padding:20px 20px 14px"><img src="' . $b . '/assets/img/logo-word.png" alt="Dj\'aki mi ta!" height="54" style="height:54px;display:block;border:0"></td></tr>'
        // beach photo
        . '<tr><td><img src="' . $b . '/assets/img/hero-beach.jpg" alt="" width="600" style="width:100%;max-width:600px;height:auto;display:block;border:0"></td></tr>'
        // gift block
        . '<tr><td align="center" style="background:#187c19;padding:30px 24px 34px;' . $font . ';color:#ffffff">'
        . '<div style="font-size:15px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#bfe6b4">' . ($renew ? 'We missed you, ' : 'A gift for you, ') . $name . '</div>'
        . '<div style="font-size:72px;line-height:1;font-weight:900;color:#f3c234;margin:14px 0 2px">' . $p . '</div>'
        . '<div style="font-size:26px;font-weight:800;margin-bottom:12px">' . ($renew ? 'BONUS POINTS 🎁' : 'FREE POINTS 🎁') . '</div>'
        . '<div style="font-size:16.5px;line-height:1.55;color:#e4f3df;max-width:440px;margin:0 auto 24px">'
        . ($renew ? 'The new Dj\'aki mi ta! is here! A brand new app, more partners and now you collect points too. <b style="color:#fff">Renew your account before ' . $until . '</b> and we add ' . $p . ' bonus points on top.'
                  : 'The new Dj\'aki mi ta! is here! A brand new app, more partners and now you collect points too. Here are ' . $p . ' to get you started.') . '</div>'
        . $btn($renew ? 'Renew &amp; get ' . $p . ' points →' : 'Claim my ' . $p . ' free points →')
        . '<div style="font-size:13px;color:#bfe6b4;margin-top:14px">' . ($renew ? 'Your details are already filled in for you' : 'One tap and they are in your account') . '</div>'
        . '</td></tr>'
        // what's new
        . '<tr><td style="padding:28px 30px 6px;' . $font . '"><div style="font-size:21px;font-weight:800;color:#0f3d14;margin-bottom:6px">What\'s new?</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">'
        . $row('🏝️', '60+ partners all over Curaçao', 'Restaurants, beaches, tours, spas and more, with discounts up to 59%.')
        . $row('⭐', 'Collect points', 'For every visit at a partner, for inviting friends and on your birthday.')
        . $row('🎁', 'Swap points for rewards', 'A keychain, a mug, a T-shirt or extra visits at your favourite place.')
        . $row('📱', 'Everything in one app', 'Your account, your discounts and your points always in your pocket.')
        . '</table></td></tr>'
        // Kadi
        . '<tr><td style="padding:10px 30px 6px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#fff8e1;border-radius:18px"><tr>'
        . '<td width="120" valign="bottom" style="padding:12px 0 0 12px"><img src="' . $b . '/assets/img/bot/kadi.png" alt="Kadi" width="110" style="width:110px;height:auto;display:block;border:0"></td>'
        . '<td valign="middle" style="padding:16px 18px;' . $font . ';color:#17221a"><b style="font-size:18px">Bon bini bek! 👋</b><br><span style="font-size:15px;line-height:1.5;color:#4f5d52">' . ($renew ? 'I\'m Kadi. Renew now, save at 60+ places all over the island and start with ' . $p . ' points for rewards!' : 'I\'m Kadi. Your points are ready and waiting. Claim them, open the app and see which rewards you can get!') . '</span></td>'
        . '</tr></table></td></tr>'
        // second button
        . '<tr><td align="center" style="padding:26px 24px 10px">' . $btn($renew ? 'Renew my account' : 'Get my ' . $p . ' points') . '</td></tr>'
        . '<tr><td align="center" style="padding:10px 30px 26px;' . $font . ';font-size:14px;color:#4f5d52;line-height:1.55">'
        . ($renew ? 'The ' . $p . ' bonus points arrive in the app after you pay, when you renew with this email address before ' . $until . '.<br>' : 'Log in with this email address.<br>')
        . 'Forgot your password? Choose a new one on the login page.<br><br><b style="color:#0f3d14">Masha danki and see you soon!</b><br>The Dj\'aki mi ta! team</td></tr>'
        . '</table>'
        . '<div style="' . $font . ';font-size:12px;color:#6b776d;padding:16px 10px;max-width:560px;line-height:1.5">You get this email because you have a Dj\'aki mi ta! account. ' . ($renew ? 'The bonus is given once per person.' : 'The button works once per person.') . '<br>Dj\'aki mi ta! · Curaçao · <a href="mailto:contact@djakimita.com" style="color:#6b776d">contact@djakimita.com</a></div>'
        . '</td></tr></table></body></html>';
}

function welcome_brevo(array $payload): array
{
    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_TIMEOUT => 60,
        CURLOPT_HTTPHEADER => ['api-key: ' . brevo_key(), 'Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload),
    ]);
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, json_decode($body, true) ?: []];
}

/** Preview to one address (button opens a preview page, gives no points). */
function welcome_preview(string $to): bool
{
    $a = brevo_send($to, '[Preview: customers with an active account] ' . welcome_subject(),
        welcome_html('Adrian', rtrim((string) config('base_url'), '/') . '/welcome.php?c=0&t=preview'));
    $b = brevo_send($to, '[Preview: customers who must renew] ' . welcome_subject(true),
        welcome_html('Adrian', rtrim((string) config('base_url'), '/') . '/checkout.php', true));
    return $a && $b;
}

/** Schedule the email for every recipient at $whenIso (e.g. 2026-12-01T07:00:00-04:00). Batches of 500. */
function welcome_schedule(PDO $db, string $whenIso, ?array $groups = null): array
{
    if ($groups === null && setting('welcome_batches', '') !== '') {
        throw new RuntimeException('Already scheduled. Cancel it first.');
    }
    $rows = welcome_recipients($db);
    $db->exec("CREATE TABLE IF NOT EXISTS welcome_targets (client_id INT NOT NULL PRIMARY KEY, kind VARCHAR(10) NOT NULL, created_at DATETIME NOT NULL) ENGINE=InnoDB");
    $ins = $db->prepare('INSERT IGNORE INTO welcome_targets (client_id, kind, created_at) VALUES (:c, :k, NOW())');
    foreach ($rows as $r) {
        $ins->execute(['c' => $r['id'], 'k' => (int) $r['active'] ? 'active' : 'renew']);
    }
    $batches = json_decode((string) setting('welcome_batches', '[]'), true) ?: [];
    foreach ($groups ?? [false, true] as $renew) {
        $group = array_values(array_filter($rows, fn($r) => (bool) (int) $r['active'] !== $renew));
        foreach (array_chunk($group, 500) as $chunk) {
            $versions = array_map(fn($r) => [
                'to' => [['email' => $r['email']]],
                'params' => ['name' => htmlspecialchars(ucfirst(mb_strtolower((string) $r['first'])) ?: 'there', ENT_QUOTES),
                             'link' => $renew ? welcome_renew_link((int) $r['id']) : welcome_link((int) $r['id'])],
            ], $chunk);
            $bid = sprintf('%04x%04x-%04x-4%03x-%04x-%012x', random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xfff), random_int(0x8000, 0xbfff), random_int(0, 0xffffffffffff));
            [$code, $res] = welcome_brevo([
                'sender' => ['email' => config('mail_from'), 'name' => config('mail_from_name')],
                'subject' => welcome_subject($renew),
                'htmlContent' => welcome_html('{{params.name}}', '{{params.link}}', $renew),
                'params' => ['name' => 'there', 'link' => rtrim((string) config('base_url'), '/')],
                'messageVersions' => $versions,
                'scheduledAt' => $whenIso,
                'batchId' => $bid,
                'tags' => [$renew ? 'welcome-renew' : 'welcome-points'],
            ]);
            if ($code >= 300) {
                throw new RuntimeException('Brevo: ' . ($res['message'] ?? ('HTTP ' . $code)) . ' (' . count($batches) . ' batches were scheduled before this)');
            }
            $batches[] = $res['batchId'] ?? $bid;
            set_setting('welcome_batches', json_encode($batches));
        }
    }
    set_setting('welcome_active', (string) count(array_filter($rows, fn($r) => (int) $r['active'])));
    set_setting('welcome_at', $whenIso);
    set_setting('welcome_count', (string) count($rows));
    return ['count' => count($rows), 'batches' => $batches];
}

function welcome_cancel(): int
{
    $n = 0;
    foreach (json_decode((string) setting('welcome_batches', '[]'), true) ?: [] as $bid) {
        $ch = curl_init('https://api.brevo.com/v3/smtp/email/' . rawurlencode($bid));
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => 'DELETE', CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => ['api-key: ' . brevo_key(), 'Accept: application/json']]);
        curl_exec($ch);
        if ((int) curl_getinfo($ch, CURLINFO_HTTP_CODE) < 300) {
            $n++;
        }
        curl_close($ch);
    }
    set_setting('welcome_batches', '');
    set_setting('welcome_at', '');
    return $n;
}

function welcome_claimed(PDO $db): int
{
    return (int) $db->query("SELECT COUNT(*) FROM points_ledger WHERE kind = 'welcome'")->fetchColumn();
}
