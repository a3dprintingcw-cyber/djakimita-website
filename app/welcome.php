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

/** One row per email address: the oldest customer id with that email. Leaves out deleted and test (margin) addresses. */
function welcome_recipients(PDO $db): array
{
    return $db->query("SELECT MIN(id) id, LOWER(TRIM(email)) email, SUBSTRING_INDEX(TRIM(MIN(username)), ' ', 1) first
                       FROM clients
                       WHERE email LIKE '%_@_%._%' AND email NOT LIKE '%@deleted.invalid' AND LOWER(email) NOT LIKE '%margin%'
                       GROUP BY LOWER(TRIM(email)) ORDER BY id")->fetchAll();
}

function welcome_subject(): string
{
    return '🎁 ' . welcome_points() . " free points for you: the new Dj'aki mi ta! is here";
}

/** The email. {{params.name}} and {{params.link}} are filled in by Brevo for each customer. */
function welcome_html(string $name = '{{params.name}}', string $link = '{{params.link}}'): string
{
    $p = welcome_points();
    $btn = 'display:inline-block;background:#187c19;color:#fff;padding:14px 26px;border-radius:999px;text-decoration:none;font-weight:bold;font-size:17px';
    return dm_mail('Bon bini na e Dj\'aki mi ta! nobo! 🎉',
        '<p>Hi ' . $name . ',</p>'
        . '<p>The new Dj\'aki mi ta! is live: a new website and a new app, with more partners and a brand new points system.</p>'
        . '<p>To celebrate, we are giving you <strong>' . $p . ' free points</strong>. Tap the button and they are added to your account right away.</p>'
        . '<p style="text-align:center;margin:26px 0"><a href="' . $link . '" style="' . $btn . '">Get my ' . $p . ' free points</a></p>'
        . '<p style="margin-bottom:6px"><strong>What can you do with points?</strong></p>'
        . '<ul style="margin-top:0;padding-left:20px;line-height:1.6"><li>Swap them for rewards, like a keychain, a mug or a T-shirt</li>'
        . '<li>Buy extra visits at your favourite partner</li>'
        . '<li>Earn more by visiting partners, inviting friends and on your birthday</li></ul>'
        . '<p>Log in with this email address. Forgot your password? Choose a new one on the login page.</p>'
        . '<p>Masha danki and see you soon!<br>The Dj\'aki mi ta! team</p>'
        . '<p style="color:#6b776d;font-size:12px;margin-top:22px">You get this email because you have a Dj\'aki mi ta! account. The button works once per person.</p>');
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
    return brevo_send($to, '[Preview] ' . welcome_subject(),
        welcome_html('Adrian', rtrim((string) config('base_url'), '/') . '/welcome.php?c=0&t=preview'));
}

/** Schedule the email for every recipient at $whenIso (e.g. 2026-12-01T07:00:00-04:00). Batches of 500. */
function welcome_schedule(PDO $db, string $whenIso): array
{
    if (setting('welcome_batches', '') !== '') {
        throw new RuntimeException('Already scheduled. Cancel it first.');
    }
    $rows = welcome_recipients($db);
    $batches = [];
    foreach (array_chunk($rows, 500) as $chunk) {
        $versions = array_map(fn($r) => [
            'to' => [['email' => $r['email']]],
            'params' => ['name' => htmlspecialchars(ucfirst(mb_strtolower((string) $r['first'])) ?: 'there', ENT_QUOTES), 'link' => welcome_link((int) $r['id'])],
        ], $chunk);
        $bid = sprintf('%04x%04x-%04x-4%03x-%04x-%012x', random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xfff), random_int(0x8000, 0xbfff), random_int(0, 0xffffffffffff));
        [$code, $res] = welcome_brevo([
            'sender' => ['email' => config('mail_from'), 'name' => config('mail_from_name')],
            'subject' => welcome_subject(),
            'htmlContent' => welcome_html(),
            'params' => ['name' => 'there', 'link' => rtrim((string) config('base_url'), '/')],
            'messageVersions' => $versions,
            'scheduledAt' => $whenIso,
            'batchId' => $bid,
            'tags' => ['welcome-points'],
        ]);
        if ($code >= 300) {
            throw new RuntimeException('Brevo: ' . ($res['message'] ?? ('HTTP ' . $code)) . ' (' . count($batches) . ' batches were scheduled before this)');
        }
        $batches[] = $res['batchId'] ?? $bid;
        set_setting('welcome_batches', json_encode($batches));
    }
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
