<?php
session_start();
require_once __DIR__ . '/../includes/auth_config.php';
if (isset($_SESSION['user'])) {
    header('Location: ' . ($_SESSION['user']['role'] === 'admin' ? '/admin/' : '/client/')); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | HBK Global</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { 'hbk-navy': '#0A1A3F', 'hbk-gold': '#C6A43F' } } } }</script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style> body { font-family: 'Sora', sans-serif; } </style>
</head>
<body class="min-h-screen bg-hbk-navy flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-10">
            <div class="w-14 h-14 bg-hbk-gold/10 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-hbk-gold/20">
                <i class="fas fa-globe-africa text-hbk-gold text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">HBK <span class="text-hbk-gold">Global</span></h1>
            <p class="text-white/50 text-sm mt-1">Sign in to continue</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm px-4 py-3 rounded-xl mb-6 text-center">
            Authentication failed. Please try again.
        </div>
        <?php endif; ?>

        <a href="<?= htmlspecialchars(googleAuthUrl()) ?>" class="flex items-center justify-center gap-3 w-full bg-white text-gray-700 font-semibold py-3.5 px-6 rounded-xl hover:bg-gray-50 transition shadow-lg">
            <svg width="20" height="20" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.08 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-3.59-13.46-8.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
            Continue with Google
        </a>

        <p class="text-center text-white/30 text-xs mt-8">
            <a href="/" class="hover:text-white/60 transition">← Back to website</a>
        </p>
    </div>
</body>
</html>
