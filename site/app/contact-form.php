<?php
defined('BLEGAL') or exit;

/**
 * Contact / consultation form handling.
 *  - CSRF token bound to the session
 *  - honeypot field + minimum fill time against bots
 *  - simple per-session rate limit
 *  - strict validation, header-injection safe mail()
 *  - Post/Redirect/Get to avoid duplicate submissions
 *
 * Returns ['state' => 'form'|'sent'|'error', 'errors' => [], 'old' => []]
 */
function contact_form_handle(array $site, array $config): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']);
        session_name('blegal_s');
        session_start();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    $result = ['state' => 'form', 'errors' => [], 'old' => []];

    if (isset($_GET['sent'])) {
        $result['state'] = !empty($_SESSION['sent_ok']) ? 'sent' : 'form';
        unset($_SESSION['sent_ok']);
        return $result;
    }

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        $_SESSION['form_ts'] = time();
        return $result;
    }

    $in = static fn (string $k, int $max = 200): string => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max);
    $old = [
        'name'        => $in('name', 120),
        'email'       => $in('email', 160),
        'phone'       => $in('phone', 40),
        'client_type' => $in('client_type', 60),
        'topic'       => $in('topic', 40),
        'area'        => $in('area', 80),
        'lawyer'      => $in('lawyer', 80),
        'message'     => $in('message', 5000),
        'consent'     => isset($_POST['consent']),
    ];
    $result['old'] = $old;
    $errors = [];

    // Bot / abuse checks — fail quietly with a generic message.
    $tokenOk  = hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''));
    $tooFast  = isset($_SESSION['form_ts']) && (time() - (int) $_SESSION['form_ts']) < 3;
    $honeypot = ($_POST['website'] ?? '') !== '';
    $_SESSION['submits'] = array_filter($_SESSION['submits'] ?? [], static fn ($t) => $t > time() - 3600);
    $limited  = count($_SESSION['submits']) >= 5;

    if (!$tokenOk || $tooFast || $honeypot || $limited) {
        $result['state'] = 'error';
        $result['errors']['form'] = 'Your message could not be sent. Please try again, or contact us by phone or email.';
        $_SESSION['form_ts'] = time();
        return $result;
    }

    if (mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Please enter your full name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address, e.g. name@company.com.';
    }
    if ($old['phone'] !== '' && !preg_match('/^[0-9+()\-.\s]{6,40}$/', $old['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number, or leave this field empty.';
    }
    if (!isset($site['topics'][$old['topic']])) {
        $errors['topic'] = 'Please choose the type of enquiry.';
    }
    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Please briefly describe your matter (at least 10 characters).';
    }
    if (!$old['consent']) {
        $errors['consent'] = 'Please confirm you have read the privacy notice.';
    }

    if ($errors) {
        $result['state'] = 'error';
        $result['errors'] = $errors;
        return $result;
    }

    // Build the email. Only whitelisted, CR/LF-free values go into headers.
    $clean = static fn (string $s): string => str_replace(["\r", "\n", "%0a", "%0d"], ' ', $s);
    $area   = $old['area'] !== '' ? (expertise_by_slug($old['area'])['title'] ?? '') : '';
    $lawyer = $old['lawyer'] !== '' ? (lawyer_by_slug($old['lawyer'])['name'] ?? '') : '';

    $body = "New enquiry from the bLEGAL website\n"
        . str_repeat('-', 40) . "\n"
        . 'Enquiry:      ' . $site['topics'][$old['topic']] . "\n"
        . 'Name:         ' . $old['name'] . "\n"
        . 'Email:        ' . $old['email'] . "\n"
        . 'Phone:        ' . ($old['phone'] ?: '-') . "\n"
        . 'Client type:  ' . ($old['client_type'] ?: '-') . "\n"
        . 'Area:         ' . ($area ?: '-') . "\n"
        . 'Lawyer:       ' . ($lawyer ?: '-') . "\n"
        . str_repeat('-', 40) . "\n\n"
        . $old['message'] . "\n";

    $subject = '=?UTF-8?B?' . base64_encode($config['mail_subject'] . ' — ' . $site['topics'][$old['topic']] . ' — ' . $clean($old['name'])) . '?=';
    $headers = implode("\r\n", [
        'From: bLEGAL Website <' . $config['mail_from'] . '>',
        'Reply-To: ' . $clean($old['email']),
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Mailer: bLEGAL-site',
    ]);

    $sent = @mail($config['mail_to'], $subject, $body, $headers, '-f' . $config['mail_from']);

    if (!$sent) {
        error_log('bLEGAL contact form: mail() failed');
        $result['state'] = 'error';
        $result['errors']['form'] = 'We could not send your message right now. Please call us on ' . $site['firm']['phones'][0] . ' or email ' . $site['firm']['email'] . '.';
        return $result;
    }

    $_SESSION['submits'][] = time();
    $_SESSION['sent_ok']   = true;
    $_SESSION['csrf']      = bin2hex(random_bytes(32));
    header('Location: ' . url('contact.php', ['sent' => 1], 'enquiry'), true, 303);
    exit;
}
