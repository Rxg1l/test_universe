<?php
// header.php - Versi sederhana dengan path absolut

$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
$is_admin = $is_logged_in && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Gunakan path absolut dari root website
$base_url = '/universe_app/'; // Sesuaikan dengan path project Anda

// Tentukan home link berdasarkan status login
if ($is_logged_in) {
    $home_link = $is_admin ? $base_url . 'admin.php' : $base_url . 'user/dashboard.php';
} else {
    $home_link = $base_url . 'home.php';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CosmoPedia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
    }

    .text-gradient {
        background: linear-gradient(90deg, #8B5CF6, #3B82F6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    html {
        scroll-behavior: smooth;
    }
    </style>
</head>

<body class="bg-slate-950 text-white overflow-x-hidden">

    <header class="w-full py-6 px-4 md:px-8 lg:px-16 flex justify-between items-center">
        <a href="<?= $home_link ?>" class="text-2xl font-bold text-gradient">CosmoPedia</a>

        <nav>
            <ul class="flex gap-6 list-none m-0 p-0">
                <?php if ($is_logged_in): ?>
                <?php if ($is_admin): ?>
                <!-- Navigation untuk ADMIN -->
                <li><a href="<?= $home_link ?>" class="text-white hover:text-blue-300 transition-colors">Dashboard
                        Admin</a></li>
                <li><a href="<?= $base_url ?>admin/manage-galaxy.php"
                        class="text-white hover:text-blue-300 transition-colors">Kelola Galaksi</a></li>
                <li><a href="<?= $base_url ?>admin/manage-planet.php"
                        class="text-white hover:text-blue-300 transition-colors">Kelola Planet</a></li>
                <li><a href="<?= $base_url ?>admin/manage-users.php"
                        class="text-white hover:text-blue-300 transition-colors">Kelola User</a></li>
                <?php else: ?>
                <!-- Navigation untuk USER BIASA -->
                <li><a href="<?= $home_link ?>" class="text-white hover:text-blue-300 transition-colors">Dashboard</a>
                </li>
                <li><a href="<?= $base_url ?>user/dashboard.php#galaxy-section"
                        class="text-white hover:text-blue-300 transition-colors">Galaksi</a></li>
                <li><a href="<?= $base_url ?>user/dashboard.php#planet-section"
                        class="text-white hover:text-blue-300 transition-colors">Planet</a></li>
                <?php endif; ?>
                <?php else: ?>
                <!-- Navigation untuk public -->
                <li><a href="<?= $base_url ?>home.php"
                        class="text-white hover:text-blue-300 transition-colors">Beranda</a></li>
                <li><a href="<?= $base_url ?>home.php#galaxy-section"
                        class="text-white hover:text-blue-300 transition-colors">Galaksi</a></li>
                <li><a href="<?= $base_url ?>home.php#planet-section"
                        class="text-white hover:text-blue-300 transition-colors">Planet</a></li>
                <?php endif; ?>
                <li><a href="<?= $base_url ?>about.php"
                        class="text-white hover:text-blue-300 transition-colors">Tentang</a></li>
            </ul>
        </nav>

        <div class="flex items-center gap-4">
            <?php if ($is_logged_in): ?>
            <span class="text-slate-300">
                Welcome, <?= htmlspecialchars($_SESSION['username']); ?>
                <?php if ($is_admin): ?><span class="text-red-400">(Admin)</span><?php endif; ?>
            </span>
            <a href="<?= $base_url ?>pages/logout.php"
                class="bg-rose-600 hover:bg-rose-700 px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                <span>🚪</span>
                <span>Logout</span>
            </a>
            <?php else: ?>
            <a href="<?= $base_url ?>pages/login.php"
                class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition-colors">
                Login
            </a>
            <a href="<?= $base_url ?>pages/register.php"
                class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg transition-colors">
                Register
            </a>
            <?php endif; ?>
        </div>
    </header>
    <main class="w-full px-4 md:px-8 lg:px-16">