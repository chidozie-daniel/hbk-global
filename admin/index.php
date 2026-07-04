<?php
session_start();
require_once __DIR__ . '/../includes/auth_config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /auth/login.php'); exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | HBK Global</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { 'hbk-navy': '#0A1A3F', 'hbk-indigo': '#2D3B6F', 'hbk-gold': '#C6A43F', 'hbk-slate': '#F8F9FC' } } } }</script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style> body { font-family: 'Sora', sans-serif; } </style>
</head>
<body class="bg-hbk-slate min-h-screen">

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 w-64 bg-hbk-navy flex flex-col z-40">
        <div class="px-6 py-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-hbk-gold/10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-globe-africa text-hbk-gold"></i>
                </div>
                <span class="font-bold text-white text-lg">HBK <span class="text-hbk-gold">Global</span></span>
            </div>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="/admin/" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-white/10 text-white text-sm font-medium">
                <i class="fas fa-th-large w-4 text-hbk-gold"></i> Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-users w-4 text-hbk-gold"></i> Customers
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-graduation-cap w-4 text-hbk-gold"></i> Applications
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-hospital-user w-4 text-hbk-gold"></i> Medical Requests
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-passport w-4 text-hbk-gold"></i> Travel Requests
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-box w-4 text-hbk-gold"></i> Cargo Requests
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-credit-card w-4 text-hbk-gold"></i> Payments
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-chart-bar w-4 text-hbk-gold"></i> Reports
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/50 hover:bg-white/5 hover:text-white text-sm transition">
                <i class="fas fa-cog w-4 text-hbk-gold"></i> Settings
            </a>
        </nav>
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-4 py-3">
                <?php if ($user['avatar']): ?>
                <img src="<?= htmlspecialchars($user['avatar']) ?>" class="w-8 h-8 rounded-full" alt="">
                <?php else: ?>
                <div class="w-8 h-8 bg-hbk-gold/20 rounded-full flex items-center justify-center"><i class="fas fa-user text-hbk-gold text-xs"></i></div>
                <?php endif; ?>
                <div class="flex-1 min-w-0">
                    <div class="text-white text-xs font-medium truncate"><?= htmlspecialchars($user['name']) ?></div>
                    <div class="text-white/40 text-xs truncate"><?= htmlspecialchars($user['email']) ?></div>
                </div>
                <a href="/auth/logout.php" title="Sign out" class="text-white/30 hover:text-white transition"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-hbk-navy">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>.</p>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <?php foreach([
                ['fas fa-graduation-cap', 'Study Applications', '—', 'bg-blue-50 text-blue-600'],
                ['fas fa-hospital-user',  'Medical Requests',   '—', 'bg-red-50 text-red-600'],
                ['fas fa-passport',       'Travel Requests',    '—', 'bg-purple-50 text-purple-600'],
                ['fas fa-box',            'Cargo Requests',     '—', 'bg-amber-50 text-amber-600'],
            ] as [$icon, $label, $val, $iconClass]): ?>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-500 text-sm"><?= $label ?></span>
                    <div class="w-9 h-9 rounded-xl <?= $iconClass ?> flex items-center justify-center">
                        <i class="<?= $icon ?> text-sm"></i>
                    </div>
                </div>
                <div class="text-3xl font-bold text-hbk-navy"><?= $val ?></div>
                <p class="text-xs text-gray-400 mt-1">Database not connected yet</p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Coming Soon Panels -->
        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="font-bold text-hbk-navy mb-4">Recent Submissions</h2>
                <div class="text-center py-12 text-gray-400">
                    <i class="fas fa-database text-3xl mb-3 opacity-30"></i>
                    <p class="text-sm">Connect a database to see submissions here.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="font-bold text-hbk-navy mb-4">Quick Actions</h2>
                <div class="space-y-3">
                    <a href="/" target="_blank" class="flex items-center gap-3 p-3 rounded-xl hover:bg-hbk-slate transition text-sm text-gray-600">
                        <i class="fas fa-external-link-alt text-hbk-gold w-4"></i> View Website
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-hbk-slate transition text-sm text-gray-600">
                        <i class="fas fa-envelope text-hbk-gold w-4"></i> Check Enquiries
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-hbk-slate transition text-sm text-gray-600">
                        <i class="fas fa-cog text-hbk-gold w-4"></i> System Settings
                    </a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
