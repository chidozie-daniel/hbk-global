<?php
session_start();
require_once __DIR__ . '/../includes/auth_config.php';

if (!isset($_GET['code'])) {
    header('Location: /auth/login.php'); exit;
}

// Exchange code for access token
$response = file_get_contents('https://oauth2.googleapis.com/token', false, stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query([
            'code'          => $_GET['code'],
            'client_id'     => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri'  => GOOGLE_REDIRECT_URI,
            'grant_type'    => 'authorization_code',
        ]),
    ],
]));

$token = json_decode($response, true);
if (empty($token['access_token'])) {
    header('Location: /auth/login.php?error=token'); exit;
}

// Fetch user info
$userInfo = json_decode(file_get_contents('https://www.googleapis.com/oauth2/v2/userinfo', false, stream_context_create([
    'http' => ['header' => 'Authorization: Bearer ' . $token['access_token']],
])), true);

if (empty($userInfo['email'])) {
    header('Location: /auth/login.php?error=userinfo'); exit;
}

$_SESSION['user'] = [
    'email'  => $userInfo['email'],
    'name'   => $userInfo['name'],
    'avatar' => $userInfo['picture'] ?? '',
    'role'   => isAdmin($userInfo['email']) ? 'admin' : 'client',
];

header('Location: ' . (isAdmin($userInfo['email']) ? '/admin/' : '/client/')); exit;
