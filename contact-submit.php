<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/lib/PHPMailer/src/Exception.php';
require_once __DIR__ . '/lib/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/lib/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/includes/security.php';

$mailConfig = require __DIR__ . '/includes/mail-config.php';

header('Content-Type: application/json; charset=UTF-8');

function respondJson(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

function clientIpAddress(): string
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    return $ip !== '' ? $ip : '0.0.0.0';
}

function isAllowedOrigin(): bool
{
    $origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
    if ($origin === '') {
        return true;
    }

    $originHost = (string) (parse_url($origin, PHP_URL_HOST) ?: '');
    $serverHost = (string) ($_SERVER['HTTP_HOST'] ?? '');

    return strcasecmp($originHost, $serverHost) === 0;
}

function enforceRateLimit(string $ip, int $windowSeconds = 600, int $maxAttempts = 6): bool
{
    $storageDir = __DIR__ . '/storage';
    if (!is_dir($storageDir)) {
        @mkdir($storageDir, 0755, true);
    }

    $rateFile = $storageDir . '/rate-limit-contact.json';
    $now = time();
    $data = [];

    if (is_file($rateFile)) {
        $json = (string) @file_get_contents($rateFile);
        $decoded = json_decode($json, true);
        if (is_array($decoded)) {
            $data = $decoded;
        }
    }

    foreach ($data as $key => $entry) {
        $lastTs = (int) ($entry['last'] ?? 0);
        if ($lastTs < ($now - $windowSeconds)) {
            unset($data[$key]);
        }
    }

    $key = hash('sha256', $ip);
    $entry = $data[$key] ?? ['count' => 0, 'last' => $now];
    $count = (int) ($entry['count'] ?? 0);
    $last = (int) ($entry['last'] ?? $now);

    if ($last < ($now - $windowSeconds)) {
        $count = 0;
    }

    $count++;
    $data[$key] = ['count' => $count, 'last' => $now];

    @file_put_contents($rateFile, json_encode($data), LOCK_EX);

    return $count <= $maxAttempts;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respondJson(405, [
        'ok' => false,
        'message' => 'Method not allowed.',
    ]);
}

if (!isAllowedOrigin()) {
    respondJson(403, [
        'ok' => false,
        'message' => 'Blocked request origin.',
    ]);
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));
$service = trim((string) ($_POST['service'] ?? 'General inquiry'));
$message = trim((string) ($_POST['message'] ?? ''));
$honeypot = trim((string) ($_POST['company'] ?? ''));
$csrfToken = (string) ($_POST['csrf_token'] ?? '');

if (!hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $csrfToken)) {
    respondJson(403, [
        'ok' => false,
        'message' => 'Invalid security token. Refresh the page and try again.',
    ]);
}

if (!enforceRateLimit(clientIpAddress())) {
    respondJson(429, [
        'ok' => false,
        'message' => 'Too many requests. Please wait and try again.',
    ]);
}

if ($honeypot !== '') {
    respondJson(200, [
        'ok' => true,
        'message' => 'Message sent successfully.',
    ]);
}

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    respondJson(422, [
        'ok' => false,
        'message' => 'Please complete all required fields.',
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respondJson(422, [
        'ok' => false,
        'message' => 'Please provide a valid email address.',
    ]);
}

if (strlen($email) > 120 || strlen($name) > 80 || strlen($subject) > 120 || strlen($message) > 4000) {
    respondJson(422, [
        'ok' => false,
        'message' => 'One or more fields are too long.',
    ]);
}

if (!preg_match('/^[A-Za-z .,\'\-]{2,80}$/', $name)) {
    respondJson(422, [
        'ok' => false,
        'message' => 'Please provide a valid full name.',
    ]);
}

if (strlen($subject) < 3) {
    respondJson(422, [
        'ok' => false,
        'message' => 'Subject should be at least 3 characters long.',
    ]);
}

if (strlen($message) < 10) {
    respondJson(422, [
        'ok' => false,
        'message' => 'Message should be at least 10 characters long.',
    ]);
}

$allowedServices = ['software', 'mobile', 'web', 'fintech', 'ai', 'cloud', 'security', 'other'];
if (!in_array($service, $allowedServices, true)) {
    respondJson(422, [
        'ok' => false,
        'message' => 'Please choose a valid service option.',
    ]);
}

$recipient = (string) ($mailConfig['recipient'] ?? 'info@innaynovatech.com');

$safeName = preg_replace('/[\r\n]+/', ' ', $name) ?: 'Website Visitor';
$safeSubject = preg_replace('/[\r\n]+/', ' ', $subject) ?: 'Contact Form Message';
$safeService = preg_replace('/[\r\n]+/', ' ', $service) ?: 'General inquiry';

$mailSubject = '[Website Contact] ' . $safeSubject;
$textBody = "Name: {$safeName}\n"
    . "Email: {$email}\n"
    . "Service: {$safeService}\n"
    . "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\n"
    . "Date: " . gmdate('c') . "\n\n"
    . "Message:\n{$message}\n";

$htmlBody = '<h2>New Contact Message</h2>'
    . '<p><strong>Name:</strong> ' . htmlspecialchars($safeName, ENT_QUOTES, 'UTF-8') . '</p>'
    . '<p><strong>Email:</strong> ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</p>'
    . '<p><strong>Service:</strong> ' . htmlspecialchars($safeService, ENT_QUOTES, 'UTF-8') . '</p>'
    . '<p><strong>IP:</strong> ' . htmlspecialchars((string) ($_SERVER['REMOTE_ADDR'] ?? 'Unknown'), ENT_QUOTES, 'UTF-8') . '</p>'
    . '<p><strong>Date:</strong> ' . gmdate('c') . '</p>'
    . '<hr>'
    . '<p><strong>Message:</strong></p>'
    . '<p>' . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . '</p>';

try {
    $mail = new PHPMailer(true);

    $smtpHost = (string) ($mailConfig['smtp']['host'] ?? '');
    $smtpPort = (int) ($mailConfig['smtp']['port'] ?? 587);
    $smtpUser = (string) ($mailConfig['smtp']['username'] ?? '');
    $smtpPass = (string) ($mailConfig['smtp']['password'] ?? '');
    $smtpSecure = strtolower((string) ($mailConfig['smtp']['secure'] ?? 'tls'));
    $smtpAuth = (bool) ($mailConfig['smtp']['auth'] ?? true);
    $fromEmail = (string) ($mailConfig['from_email'] ?? 'no-reply@innaynovatech.com');
    $fromName = (string) ($mailConfig['from_name'] ?? 'Innaynova Website');

    if ($smtpHost === '') {
        throw new Exception('SMTP host is not configured.');
    }

    if ($smtpAuth && ($smtpUser === '' || $smtpPass === '')) {
        throw new Exception('SMTP authentication is enabled but username/password are missing.');
    }

    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->Port = $smtpPort > 0 ? $smtpPort : 587;
    $mail->SMTPAuth = $smtpAuth;

    if ($smtpAuth) {
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPass;
    }

    if ($smtpSecure === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }

    $mail->CharSet = 'UTF-8';
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($recipient);
    $mail->addReplyTo($email, $safeName);
    $mail->Subject = $mailSubject;
    $mail->isHTML(true);
    $mail->Body = $htmlBody;
    $mail->AltBody = $textBody;

    $mail->send();

    respondJson(200, [
        'ok' => true,
        'message' => 'Thank you. Your message has been received.',
    ]);
} catch (Exception $e) {
    $storageDir = __DIR__ . '/storage';
    if (!is_dir($storageDir)) {
        @mkdir($storageDir, 0755, true);
    }

    $fallbackLog = $storageDir . '/contact-leads.log';
    $errorLine = '[MAILER ERROR] ' . $e->getMessage() . "\n";
    @file_put_contents($fallbackLog, str_repeat('-', 60) . "\n" . $errorLine . $textBody . "\n", FILE_APPEND);

    respondJson(500, [
        'ok' => false,
        'message' => 'Sorry, we could not send your message right now. Please try again shortly.',
    ]);
}
