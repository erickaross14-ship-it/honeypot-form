<?php
/**
 * submit.php — Server-side honeypot check & form handler
 *
 * This is the authoritative spam filter.
 * Never rely on client-side JS alone — bots can bypass it.
 *
 * Setup:
 *   1. Set your email address in $config below.
 *   2. Upload this file alongside index.html on any PHP host.
 *   3. Done — no database or library needed.
 */

// ── Config ───────────────────────────────────────────────────────────
$config = [
    'to_email'    => 'you@example.com',   // <-- change this to your email
    'from_name'   => 'Contact Form',
    'subject'     => 'New contact form submission',
    'rate_limit'  => true,   // basic IP rate-limit (1 submission / 30s)
];

// ── Helpers ──────────────────────────────────────────────────────────
function json_response(int $status, string $message): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode(['message' => $message]);
    exit;
}

function sanitize(string $value): string {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

// ── Only accept POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, 'Method not allowed.');
}

// ── Honeypot check ───────────────────────────────────────────────────
// If the hidden "website" field has any value → bot.
// Return 200 so smart bots think they succeeded.
$honeypot = $_POST['website'] ?? '';
if ($honeypot !== '') {
    error_log('[honeypot] Bot submission dropped from IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    json_response(200, 'Message sent.');  // silent drop
}

// ── Basic rate limiting (session-based) ─────────────────────────────
if ($config['rate_limit']) {
    session_start();
    $now = time();
    $last = $_SESSION['last_submit'] ?? 0;
    if ($now - $last < 30) {
        json_response(429, 'Please wait a moment before submitting again.');
    }
    $_SESSION['last_submit'] = $now;
}

// ── Collect & sanitize input ─────────────────────────────────────────
$name    = sanitize($_POST['name']    ?? '');
$email   = sanitize($_POST['email']   ?? '');
$message = sanitize($_POST['message'] ?? '');

// ── Validate ─────────────────────────────────────────────────────────
if (empty($name) || empty($email) || empty($message)) {
    json_response(400, 'All fields are required.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(400, 'Invalid email address.');
}

if (strlen($message) > 5000) {
    json_response(400, 'Message is too long.');
}

// ── Send email ───────────────────────────────────────────────────────
$to      = $config['to_email'];
$subject = $config['subject'];

$body  = "New message from your contact form:\n\n";
$body .= "Name:    {$name}\n";
$body .= "Email:   {$email}\n";
$body .= "Message:\n{$message}\n\n";
$body .= "---\n";
$body .= "Submitted: " . date('Y-m-d H:i:s T') . "\n";
$body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n";

$headers  = "From: {$config['from_name']} <no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ">\r\n";
$headers .= "Reply-To: {$name} <{$email}>\r\n";
$headers .= "X-Mailer: PHP/" . PHP_VERSION;

$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    json_response(200, 'Message sent successfully.');
} else {
    error_log('[contact-form] mail() failed for submission from: ' . $email);
    json_response(500, 'Failed to send message. Please try again.');
}
