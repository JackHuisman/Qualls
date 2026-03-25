<?php
/**
 * Contact form handler — Gary S. Qualls, Attorney at Law
 * Accepts POST only, validates, and sends email via PHP mail().
 */

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ── Honeypot check ──────────────────────────────────────────
// Bots fill hidden fields; real users don't
$honeypot = isset($_POST['website']) ? trim($_POST['website']) : '';
if ($honeypot !== '') {
    // Silent redirect — no error, no send
    header('Location: index.php');
    exit;
}

// ── Session-based rate limiting ─────────────────────────────
session_start();
$now = time();
if (isset($_SESSION['last_submit']) && ($now - $_SESSION['last_submit']) < 60) {
    header('Location: index.php?error=1');
    exit;
}

// ── Sanitize inputs ─────────────────────────────────────────
$name    = trim(htmlspecialchars(filter_input(INPUT_POST, 'name',    FILTER_SANITIZE_SPECIAL_CHARS) ?? ''));
$email   = trim(filter_input(INPUT_POST, 'email',   FILTER_SANITIZE_EMAIL) ?? '');
$phone   = trim(htmlspecialchars(filter_input(INPUT_POST, 'phone',   FILTER_SANITIZE_SPECIAL_CHARS) ?? ''));
$org     = trim(htmlspecialchars(filter_input(INPUT_POST, 'org',     FILTER_SANITIZE_SPECIAL_CHARS) ?? ''));
$matter  = trim(htmlspecialchars(filter_input(INPUT_POST, 'matter',  FILTER_SANITIZE_SPECIAL_CHARS) ?? ''));
$message = trim(htmlspecialchars(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS) ?? ''));

// ── Validate ────────────────────────────────────────────────
$errors = [];

if (empty($name)) {
    $errors[] = 'Name is required.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

if (strlen($message) < 20) {
    $errors[] = 'Please provide a message of at least 20 characters.';
}

if (!empty($errors)) {
    header('Location: index.php?error=1');
    exit;
}

// ── Allowed matter types ─────────────────────────────────────
$allowed_matters = [
    'Healthcare & FDA',
    'Appellate Litigation',
    'Commercial Dispute',
    'Healthcare Payor-Provider',
    'International Arbitration',
    'Other',
];
if (!in_array($matter, $allowed_matters, true)) {
    $matter = 'Not specified';
}

// ── Build email body ─────────────────────────────────────────
$to      = 'gary@quallslegal.com';
$subject = 'New Inquiry — Qualls Legal';

$body  = "New inquiry received from quallslegal.com\n";
$body .= str_repeat('-', 50) . "\n\n";
$body .= "Name:         {$name}\n";
$body .= "Email:        {$email}\n";
$body .= "Phone:        " . ($phone ?: 'Not provided') . "\n";
$body .= "Organization: " . ($org   ?: 'Not provided') . "\n";
$body .= "Matter Type:  " . ($matter ?: 'Not specified') . "\n\n";
$body .= "Message:\n{$message}\n\n";
$body .= str_repeat('-', 50) . "\n";
$body .= "Sent: " . date('F j, Y, g:i a T') . "\n";

// ── Email headers ────────────────────────────────────────────
$headers  = "From: noreply@quallslegal.com\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// ── Send ────────────────────────────────────────────────────
$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    $_SESSION['last_submit'] = $now;
    header('Location: index.php?sent=1');
} else {
    header('Location: index.php?error=1');
}

exit;
