<?php
require_once __DIR__ . '/mail_config.php';
require_once __DIR__ . '/mail/PHPMailer.php';
require_once __DIR__ . '/mail/SMTP.php';
require_once __DIR__ . '/mail/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$sender_name     = htmlspecialchars(trim($_POST['sender_name']     ?? ''));
$receiver_name   = htmlspecialchars(trim($_POST['receiver_name']   ?? ''));
$sender_phone    = htmlspecialchars(trim($_POST['sender_phone']    ?? ''));
$receiver_phone  = htmlspecialchars(trim($_POST['receiver_phone']  ?? ''));
$receiver_address= htmlspecialchars(trim($_POST['receiver_address']?? ''));
$speed           = htmlspecialchars(trim($_POST['speed']           ?? ''));
$message         = htmlspecialchars(trim($_POST['message']         ?? ''));
$email           = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);

if (!$sender_name || !filter_var($email, FILTER_VALIDATE_EMAIL)) { echo json_encode(['success' => false]); exit; }

function mailer(): PHPMailer {
    $m = new PHPMailer(true);
    $m->isSMTP(); $m->Host = SMTP_HOST; $m->SMTPAuth = true;
    $m->Username = SMTP_USER; $m->Password = SMTP_PASS;
    $m->SMTPSecure = 'tls'; $m->Port = SMTP_PORT;
    $m->setFrom(SMTP_FROM, SMTP_FROM_NAME); $m->CharSet = 'UTF-8';
    return $m;
}

$row = fn($label, $val) => "<tr><td style='padding:10px 0;border-bottom:1px solid #f3f4f6;color:#6b7280;width:180px'>{$label}</td><td style='padding:10px 0;border-bottom:1px solid #f3f4f6'>{$val}</td></tr>";

try {
    $admin = mailer();
    $admin->addAddress(ADMIN_EMAIL);
    $admin->Subject = "Cargo Shipping Request — {$sender_name}";
    $admin->isHTML(true);
    $admin->Body = "
    <div style='font-family:Georgia,serif;max-width:600px;margin:auto;color:#1a2744'>
        <div style='background:#1a2744;padding:24px 32px'><h1 style='color:#c9a84c;margin:0;font-size:22px;letter-spacing:2px'>HBK GLOBAL</h1><p style='color:#fff;margin:4px 0 0;font-size:13px;letter-spacing:1px'>CARGO SHIPPING REQUEST</p></div>
        <div style='padding:32px;border:1px solid #e5e7eb;border-top:none'>
            <table style='width:100%;border-collapse:collapse;font-size:15px'>
                {$row('Sender', $sender_name)}{$row('Sender Phone', $sender_phone)}{$row('Sender Email', "<a href='mailto:{$email}' style='color:#1a2744'>{$email}</a>")}{$row('Receiver', $receiver_name)}{$row('Receiver Phone', $receiver_phone)}{$row('Receiver Address', $receiver_address)}{$row('Delivery Speed', $speed)}{$row('Contents / Notes', $message)}
            </table>
        </div>
    </div>";
    $admin->send();

    $user = mailer();
    $user->addAddress($email, $sender_name);
    $user->Subject = "Your Cargo Request — HBK Global";
    $user->isHTML(true);
    $user->Body = "
    <div style='font-family:Georgia,serif;max-width:600px;margin:auto;color:#1a2744'>
        <div style='background:#1a2744;padding:24px 32px'><h1 style='color:#c9a84c;margin:0;font-size:22px;letter-spacing:2px'>HBK GLOBAL</h1></div>
        <div style='padding:32px;border:1px solid #e5e7eb;border-top:none'>
            <p style='font-size:16px'>Dear {$sender_name},</p>
            <p style='font-size:15px;line-height:1.7;color:#4b5563'>We have received your cargo shipping request to <strong style='color:#1a2744'>{$receiver_name}</strong> in India via <strong style='color:#1a2744'>{$speed}</strong> delivery. A logistics coordinator will contact you shortly with pricing and pickup details.</p>
            <p style='font-size:15px;line-height:1.7;color:#4b5563'>Questions? Contact us at <a href='mailto:info@hbkglobalservices.com' style='color:#c9a84c'>info@hbkglobalservices.com</a>.</p>
            <p style='margin-top:32px;font-size:15px;color:#1a2744'>Warm regards,<br><strong>The HBK Global Team</strong></p>
        </div>
        <div style='padding:16px 32px;background:#f9fafb;border:1px solid #e5e7eb;border-top:none;font-size:12px;color:#9ca3af'>HBK Global Services &nbsp;|&nbsp; Kampala, Uganda</div>
    </div>";
    $user->send();

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
