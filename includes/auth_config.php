<?php
$localAuthConfig = __DIR__ . '/auth_config.local.php';
if (file_exists($localAuthConfig)) {
    require $localAuthConfig;
} else {
    define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
    define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
}

define('GOOGLE_REDIRECT_URI',  (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/auth/callback.php');

// Emails recognised as admins
define('ADMIN_EMAILS', ['thehbkglobal@gmail.com']);

function isAdmin(string $email): bool {
    return in_array(strtolower($email), array_map('strtolower', ADMIN_EMAILS));
}

function googleAuthUrl(): string {
    $params = http_build_query([
        'client_id'     => GOOGLE_CLIENT_ID,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'response_type' => 'code',
        'scope'         => 'email profile',
        'access_type'   => 'online',
        'prompt'        => 'select_account',
    ]);
    return 'https://accounts.google.com/o/oauth2/auth?' . $params;
}
