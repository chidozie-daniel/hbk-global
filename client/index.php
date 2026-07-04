<?php
session_start();
require_once __DIR__ . '/../includes/auth_config.php';
if (!isset($_SESSION['user'])) {
    header('Location: /auth/login.php'); exit;
}
if ($_SESSION['user']['role'] === 'admin') {
    header('Location: /admin/'); exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | HBK Global</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { 'hbk-navy': '#0A1A3F', 'hbk-gold': '#C6A43F', 'hbk-slate': '#F8F9FC' } } } }</script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style> body { font-family: 'Sora', sans-serif; } </style>
</head>
<body class="bg-hbk-slate min-h-screen">
    <nav class="bg-hbk-navy px-6 py-4 flex items-center justify-between">
        <span class="font-bold text-white">HBK <span class="text-hbk-gold">Global</span></span>
        <div class="flex items-center gap-4">
            <?php if ($user['avatar']): ?>
            <img src="<?= htmlspecialchars($user['avatar']) ?>" class="w-8 h-8 rounded-full" alt="">
            <?php endif; ?>
            <span class="text-white/70 text-sm"><?= htmlspecialchars($user['name']) ?></span>
            <a href="/auth/logout.php" class="text-white/40 hover:text-white text-sm transition">Sign out</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-12">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-hbk-navy">My Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Track your requests and applications with HBK Global.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-6 mb-10">
            <?php foreach([
                ['fas fa-graduation-cap', 'Study Applications',  'bg-blue-50 text-blue-600'],
                ['fas fa-hospital-user',  'Medical Requests',    'bg-red-50 text-red-600'],
                ['fas fa-passport',       'Travel Requests',     'bg-purple-50 text-purple-600'],
                ['fas fa-box',            'Cargo Requests',      'bg-amber-50 text-amber-600'],
            ] as [$icon, $label, $iconClass]): ?>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl <?= $iconClass ?> flex items-center justify-center flex-shrink-0">
                    <i class="<?= $icon ?>"></i>
                </div>
                <div>
                    <div class="font-semibold text-hbk-navy"><?= $label ?></div>
                    <div class="text-xs text-gray-400 mt-0.5">No submissions yet</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center">
            <i class="fas fa-paper-plane text-hbk-gold text-3xl mb-4"></i>
            <h2 class="font-bold text-hbk-navy text-lg mb-2">Ready to get started?</h2>
            <p class="text-gray-500 text-sm mb-6">Browse our services and submit a request — we'll get back to you within 48 hours.</p>
            <a href="/" class="bg-hbk-navy text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-hbk-indigo transition">Explore Services</a>
        </div>
    </main>
</body>
</html>
