<?php
/**
 * bLEGAL — contact form mail endpoint.
 *
 * The whole website is static HTML. This is the only server-side file: it
 * receives the form on contact.html, validates it, e-mails it to the Firm,
 * and redirects back to contact.html?status=sent|invalid|error.
 *
 * Settings: edit the three constants below.
 */
declare(strict_types=1);

const MAIL_TO      = 'info@blegal.me';
const MAIL_FROM    = 'website@blegal.me';   // a mailbox on the blegal.me domain (SPF/DKIM)
const SITE_ORIGIN  = 'https://blegal.me';

const TOPICS = [
    'consultation'  => 'Schedule a consultation',
    'assistance'    => 'Request legal assistance',
    'corporate'     => 'Corporate / business matter',
    'international' => 'International enquiry',
    'careers'       => 'Careers / application',
    'other'         => 'Other',
];
const LAWYERS = [
    'andre-bassil' => 'Andre D. Bassil', 'chady-aya' => 'Chady Y. Aya', 'anna-fahd' => 'Anna Sh. Fahd',
    'larissa-daoud' => 'Larissa G. Daoud', 'sandra-el-hage' => 'Sandra A. El Hage',
];
const AREAS = [
    'business-corporate-law' => 'Business and Corporate Law', 'intellectual-property-law' => 'Intellectual Property Law',
    'bankruptcy-liquidation' => 'Bankruptcy & Liquidation', 'real-estate-law' => 'Real Estate Law',
    'inheritance-law' => 'Inheritance Law', 'leasing-law' => 'Leasing Law', 'civil-contract-law' => 'Civil Contract Law',
    'liability-torts' => 'Liability Law & Torts', 'labor-law' => 'Labor Law', 'educational-institutions' => 'Educational Institutions',
    'wakf' => 'Wakf', 'non-governmental-organizations' => 'Non-Governmental Organizations',
];
const CLIENT_TYPES = ['Individual', 'Company', 'Institution / NGO', 'Lawyer or law firm', 'Other'];

function back(string $status): never
{
    header('Location: contact.html?status=' . $status . '#enquiry', true, 303);
    exit;
}

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    back('invalid');
}

// Cross-site protection: only accept posts that come from our own pages.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && $origin !== SITE_ORIGIN) {
    back('invalid');
}

$in = static fn (string $k, int $max): string => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max);
$name    = $in('name', 120);
$email   = $in('email', 160);
$phone   = $in('phone', 40);
$type    = $in('client_type', 60);
$topic   = $in('topic', 40);
$area    = $in('area', 80);
$lawyer  = $in('lawyer', 80);
$message = $in('message', 5000);
$ts      = (int) ($_POST['ts'] ?? 0);

// Bots: honeypot filled, or submitted in under 3 seconds / older than 1 day.
if (($_POST['website'] ?? '') !== '' || $ts === 0 || time() - $ts < 3 || time() - $ts > 86400) {
    back('invalid');
}

// Simple rate limit: 5 messages per hour per IP (files in the system temp dir).
$bucket = sys_get_temp_dir() . '/blegal_rl_' . hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
$hits = array_filter(is_file($bucket) ? (array) json_decode((string) file_get_contents($bucket), true) : [], static fn ($t) => $t > time() - 3600);
if (count($hits) >= 5) {
    back('error');
}

$valid = mb_strlen($name) >= 2
    && filter_var($email, FILTER_VALIDATE_EMAIL)
    && ($phone === '' || preg_match('/^[0-9+()\-.\s]{6,40}$/', $phone))
    && isset(TOPICS[$topic])
    && mb_strlen($message) >= 10
    && isset($_POST['consent'])
    && ($area === '' || isset(AREAS[$area]))
    && ($lawyer === '' || isset(LAWYERS[$lawyer]))
    && ($type === '' || in_array($type, CLIENT_TYPES, true));
if (!$valid) {
    back('invalid');
}

$clean = static fn (string $s): string => str_replace(["\r", "\n"], ' ', $s);
$body = "New enquiry from the bLEGAL website\n" . str_repeat('-', 40) . "\n"
    . 'Enquiry:      ' . TOPICS[$topic] . "\n"
    . 'Name:         ' . $name . "\n"
    . 'Email:        ' . $email . "\n"
    . 'Phone:        ' . ($phone ?: '-') . "\n"
    . 'Client type:  ' . ($type ?: '-') . "\n"
    . 'Area:         ' . ($area ? AREAS[$area] : '-') . "\n"
    . 'Lawyer:       ' . ($lawyer ? LAWYERS[$lawyer] : '-') . "\n"
    . str_repeat('-', 40) . "\n\n" . $message . "\n";

$subject = '=?UTF-8?B?' . base64_encode('Website enquiry — ' . TOPICS[$topic] . ' — ' . $clean($name)) . '?=';
$headers = implode("\r\n", [
    'From: bLEGAL Website <' . MAIL_FROM . '>',
    'Reply-To: ' . $clean($email),
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);

if (!@mail(MAIL_TO, $subject, $body, $headers, '-f' . MAIL_FROM)) {
    error_log('bLEGAL contact form: mail() failed');
    back('error');
}

$hits[] = time();
@file_put_contents($bucket, json_encode(array_values($hits)), LOCK_EX);
back('sent');
