<?php

declare(strict_types=1);

$defaults = [
    'recipient' => 'info@innaynovatech.com',
    'from_email' => 'info@innaynovatech.com',
    'from_name' => 'Innaynova Website',
    'smtp' => [
        'host' => 'mail.innaynovatech.com',
        'port' => 587,
        'username' => 'info@innaynovatech.com',
        'password' => '',
        'secure' => 'tls', 
        'auth' => true,
    ],
];

$env = [
    'recipient' => (string) (getenv('CONTACT_FORM_RECIPIENT') ?: ''),
    'from_email' => (string) (getenv('SMTP_FROM_EMAIL') ?: ''),
    'from_name' => (string) (getenv('SMTP_FROM_NAME') ?: ''),
    'smtp' => [
        'host' => (string) (getenv('SMTP_HOST') ?: ''),
        'port' => (int) (getenv('SMTP_PORT') ?: 587),
        'username' => (string) (getenv('SMTP_USERNAME') ?: ''),
        'password' => (string) (getenv('SMTP_PASSWORD') ?: ''),
        'secure' => strtolower((string) (getenv('SMTP_SECURE') ?: 'tls')),
        'auth' => filter_var((string) (getenv('SMTP_AUTH') ?: '1'), FILTER_VALIDATE_BOOLEAN),
    ],
];

$local = [];
$localPath = __DIR__ . '/mail-config.local.php';
if (is_file($localPath)) {
    /** @var mixed $localConfig */
    $localConfig = require $localPath;
    if (is_array($localConfig)) {
        $local = $localConfig;
    }
}

$merged = array_replace_recursive($defaults, $local);
$merged = array_replace_recursive($merged, [
    'recipient' => $env['recipient'] !== '' ? $env['recipient'] : $merged['recipient'],
    'from_email' => $env['from_email'] !== '' ? $env['from_email'] : $merged['from_email'],
    'from_name' => $env['from_name'] !== '' ? $env['from_name'] : $merged['from_name'],
    'smtp' => [
        'host' => $env['smtp']['host'] !== '' ? $env['smtp']['host'] : $merged['smtp']['host'],
        'port' => $env['smtp']['port'] > 0 ? $env['smtp']['port'] : (int) $merged['smtp']['port'],
        'username' => $env['smtp']['username'] !== '' ? $env['smtp']['username'] : $merged['smtp']['username'],
        'password' => $env['smtp']['password'] !== '' ? $env['smtp']['password'] : $merged['smtp']['password'],
        'secure' => in_array($env['smtp']['secure'], ['tls', 'ssl'], true) ? $env['smtp']['secure'] : $merged['smtp']['secure'],
        'auth' => $env['smtp']['auth'],
    ],
]);

return $merged;
