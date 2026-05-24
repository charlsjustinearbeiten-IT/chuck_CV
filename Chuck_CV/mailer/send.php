<?php
/* ═══════════════════════════════════════════════════════════════
   PORTFOLIO CONTACT MAILER  —  mailer/send.php
   ═══════════════════════════════════════════════════════════════ */

// ── STEP 1: Lock in JSON header & suppress stray output FIRST ───
// This MUST be before anything else so fetch().json() never breaks.
ob_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(0); // hide PHP notices/warnings from corrupting JSON

// ── STEP 2: Only accept POST ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    http_response_code(405);
    exit(json_encode(['success' => false, 'message' => 'Method not allowed.']));
}

// ── STEP 3: Guard — make sure Composer vendor exists ─────────────
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    ob_end_clean();
    http_response_code(500);
    exit(json_encode([
        'success' => false,
        'message' => 'Server setup incomplete. Please run: composer require phpmailer/phpmailer',
    ]));
}
require_once $autoload;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ── STEP 4: YOUR SMTP CONFIG — fill these in ─────────────────────
// Gmail: Go to myaccount.google.com → Security → App Passwords → create one.
// Paste the 16-char app password below (no spaces).
define('SMTP_HOST',     'smtp.gmail.com');
define('SMTP_PORT',     587);
define('SMTP_SECURE',   PHPMailer::ENCRYPTION_STARTTLS);
define('SMTP_USERNAME', 'charlsjustinearbeiten@gmail.com'); // your Gmail
define('SMTP_PASSWORD', 'ufop axwt qasj jjrf');   // ← PASTE YOUR APP PASSWORD HERE (16 chars, no spaces)
define('MAIL_FROM',     'charlsjustinearbeiten@gmail.com'); // must match USERNAME
define('MAIL_FROM_NAME','CJA Portfolio');
define('MAIL_TO',       'charlsjustinearbeiten@gmail.com'); // where you want to receive mail
define('MAIL_TO_NAME',  'Charls Justine Ancheta');

// ── STEP 5: Guard — refuse to run with blank password ────────────
// This prevents the script from hanging while SMTP times out.
if (SMTP_PASSWORD === '' || SMTP_PASSWORD === 'your-app-password-here') {
    ob_end_clean();
    http_response_code(500);
    exit(json_encode([
        'success' => false,
        'message' => 'Mailer not configured yet. Please set your App Password in mailer/send.php.',
    ]));
}

// ── STEP 6: Honeypot anti-spam ───────────────────────────────────
if (!empty($_POST['website'])) {
    ob_end_clean();
    exit(json_encode(['success' => true, 'message' => "Message sent! I'll roar back soon. 🦕"]));
}

// ── STEP 7: Sanitise & validate ──────────────────────────────────
function clean(string $val, int $max = 500): string {
    return htmlspecialchars(trim(mb_substr($val, 0, $max)), ENT_QUOTES, 'UTF-8');
}

$name    = clean($_POST['name']    ?? '', 100);
$email   = trim($_POST['email']    ?? '');
$subject = clean($_POST['subject'] ?? '', 150);
$message = clean($_POST['message'] ?? '', 2000);

$errors = [];
if (mb_strlen($name) < 2)                              $errors[] = 'Name is too short.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))        $errors[] = 'Invalid email address.';
if (mb_strlen($subject) < 3)                           $errors[] = 'Subject is too short.';
if (mb_strlen($message) < 10)                          $errors[] = 'Message is too short.';

if ($errors) {
    ob_end_clean();
    http_response_code(422);
    exit(json_encode(['success' => false, 'message' => implode(' ', $errors)]));
}

// ── STEP 8: Rate limit (1 message per 60 s per session) ──────────
if (session_status() === PHP_SESSION_NONE) session_start();
$now = time();
if (isset($_SESSION['last_contact_send']) && ($now - $_SESSION['last_contact_send']) < 60) {
    ob_end_clean();
    http_response_code(429);
    exit(json_encode(['success' => false, 'message' => 'Please wait a moment before sending again.']));
}

// ── STEP 9: Build & send email ───────────────────────────────────
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';
    $mail->Timeout    = 10; // ← KEY FIX: fail fast instead of hanging the browser

    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->addAddress(MAIL_TO, MAIL_TO_NAME);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = '[Portfolio] ' . $subject;

    $mail->Body = '
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <style>
    body{font-family:"Segoe UI",Arial,sans-serif;background:#0d0600;color:#f5f0e8;margin:0;padding:0}
    .wrap{max-width:600px;margin:32px auto;background:#1a0d02;border:1px solid rgba(232,184,75,.3);border-radius:16px;overflow:hidden}
    .header{background:linear-gradient(135deg,#1a0a00,#3d1f0a);padding:32px;text-align:center;border-bottom:2px solid #e8b84b}
    .header h1{font-size:2rem;color:#e8b84b;margin:0;letter-spacing:.2em}
    .header p{color:#c8b89a;margin:6px 0 0;font-size:.85rem;letter-spacing:.1em}
    .body{padding:28px 32px}
    .field{margin-bottom:20px}
    .label{font-size:.7rem;text-transform:uppercase;letter-spacing:.15em;color:#7a6a55;margin-bottom:4px}
    .value{font-size:1rem;color:#f5f0e8;line-height:1.6}
    .message{background:rgba(232,184,75,.06);border:1px solid rgba(232,184,75,.2);border-radius:10px;padding:16px;white-space:pre-wrap}
    .footer{text-align:center;padding:20px;border-top:1px solid rgba(232,184,75,.2);font-size:.75rem;color:#7a6a55}
    .dino{font-size:2rem}
  </style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <div class="dino">🦕</div>
    <h1>NEW MESSAGE</h1>
    <p>Sent via your portfolio contact form</p>
  </div>
  <div class="body">
    <div class="field">
      <div class="label">From</div>
      <div class="value">' . $name . ' &lt;' . htmlspecialchars($email) . '&gt;</div>
    </div>
    <div class="field">
      <div class="label">Subject</div>
      <div class="value">' . $subject . '</div>
    </div>
    <div class="field">
      <div class="label">Message</div>
      <div class="value message">' . nl2br($message) . '</div>
    </div>
  </div>
  <div class="footer">RAWR! · CJA Portfolio Mailer · ' . date('D, d M Y H:i T') . '</div>
</div>
</body></html>';

    $mail->AltBody = "New portfolio message\n\nFrom: {$name} <{$email}>\nSubject: {$subject}\n\nMessage:\n{$message}\n\n---\nSent: " . date('D, d M Y H:i T');

    $mail->send();

    $_SESSION['last_contact_send'] = $now;

    ob_end_clean();
    echo json_encode(['success' => true, 'message' => "Message sent! I'll roar back soon. 🦕"]);

} catch (Exception $e) {
    error_log('Portfolio mailer error: ' . $mail->ErrorInfo);
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Mail could not be sent right now. Please email me directly instead.',
    ]);
}