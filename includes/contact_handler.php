<?php
require_once __DIR__ . '/mail_config.php';
require_once __DIR__ . '/mail/PHPMailer.php';
require_once __DIR__ . '/mail/SMTP.php';
require_once __DIR__ . '/mail/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false]); exit;
}

$name    = htmlspecialchars(trim($_POST['name']    ?? ''));
$email   = filter_var(trim($_POST['email']   ?? ''), FILTER_SANITIZE_EMAIL);
$phone   = htmlspecialchars(trim($_POST['phone']   ?? ''));
$service = htmlspecialchars(trim($_POST['service'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$service) {
    echo json_encode(['success' => false, 'error' => 'invalid']); exit;
}

$serviceLabels = [
    'study'   => 'Study Abroad',
    'medical' => 'Medical Travel',
    'travel'  => 'Travel & Visa',
    'cargo'   => 'Cargo & Parcel',
];
$serviceLabel = $serviceLabels[$service] ?? $service;

function mailer(): PHPMailer {
    $m = new PHPMailer(true);
    $m->isSMTP();
    $m->Host       = SMTP_HOST;
    $m->SMTPAuth   = true;
    $m->Username   = SMTP_USER;
    $m->Password   = SMTP_PASS;
    $m->SMTPSecure = 'tls';
    $m->Port       = SMTP_PORT;
    $m->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $m->CharSet    = 'UTF-8';
    return $m;
}

try {
    // --- Email to Admin ---
    $admin = mailer();
    $admin->addAddress(ADMIN_EMAIL);
    $admin->Subject = "New Enquiry: {$serviceLabel} — {$name}";
    $admin->isHTML(true);
    $admin->Body = "
        <div style='font-family:Georgia,serif;max-width:600px;margin:auto;color:#1a2744'>
            <div style='background:#1a2744;padding:24px 32px'>
                <h1 style='color:#c9a84c;margin:0;font-size:22px;letter-spacing:2px'>HBK GLOBAL</h1>
                <p style='color:#fff;margin:4px 0 0;font-size:13px;letter-spacing:1px'>NEW ENQUIRY</p>
            </div>
            <div style='padding:32px;border:1px solid #e5e7eb;border-top:none'>
                <table style='width:100%;border-collapse:collapse;font-size:15px'>
                    <tr><td style='padding:10px 0;border-bottom:1px solid #f3f4f6;color:#6b7280;width:140px'>Name</td><td style='padding:10px 0;border-bottom:1px solid #f3f4f6;font-weight:bold'>{$name}</td></tr>
                    <tr><td style='padding:10px 0;border-bottom:1px solid #f3f4f6;color:#6b7280'>Email</td><td style='padding:10px 0;border-bottom:1px solid #f3f4f6'><a href='mailto:{$email}' style='color:#1a2744'>{$email}</a></td></tr>
                    <tr><td style='padding:10px 0;border-bottom:1px solid #f3f4f6;color:#6b7280'>Phone</td><td style='padding:10px 0;border-bottom:1px solid #f3f4f6'>{$phone}</td></tr>
                    <tr><td style='padding:10px 0;border-bottom:1px solid #f3f4f6;color:#6b7280'>Service</td><td style='padding:10px 0;border-bottom:1px solid #f3f4f6;color:#c9a84c;font-weight:bold'>{$serviceLabel}</td></tr>
                    <tr><td style='padding:10px 0;color:#6b7280;vertical-align:top'>Message</td><td style='padding:10px 0'>{$message}</td></tr>
                </table>
            </div>
        </div>";
    $admin->send();

    // --- Confirmation to User ---
    $user = mailer();
    $user->addAddress($email, $name);
    $user->Subject = "We've received your enquiry — HBK Global";
    $user->isHTML(true);
    $user->Body = "
        <div style='font-family:Georgia,serif;max-width:600px;margin:auto;color:#1a2744'>
            <div style='background:#1a2744;padding:24px 32px'>
                <h1 style='color:#c9a84c;margin:0;font-size:22px;letter-spacing:2px'>HBK GLOBAL</h1>
            </div>
            <div style='padding:32px;border:1px solid #e5e7eb;border-top:none'>
                <p style='font-size:16px'>Dear {$name},</p>
                <p style='font-size:15px;line-height:1.7;color:#4b5563'>Thank you for reaching out. We have received your enquiry regarding <strong style='color:#1a2744'>{$serviceLabel}</strong> and a member of our team will be in touch with you shortly.</p>
                <p style='font-size:15px;line-height:1.7;color:#4b5563'>In the meantime, feel free to browse our services or contact us directly at <a href='mailto:info@hbkglobalservices.com' style='color:#c9a84c'>info@hbkglobalservices.com</a>.</p>
                <p style='margin-top:32px;font-size:15px;color:#1a2744'>Warm regards,<br><strong>The HBK Global Team</strong></p>
            </div>
            <div style='padding:16px 32px;background:#f9fafb;border:1px solid #e5e7eb;border-top:none;font-size:12px;color:#9ca3af'>
                HBK Global Services &nbsp;|&nbsp; Kampala, Uganda
            </div>
        </div>";
    $user->send();

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
