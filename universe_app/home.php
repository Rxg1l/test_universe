<?php
// home.php - PUBLIC ACCESS (no session check)
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CosmoPedia - Explore the Universe</title>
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

    <!-- Header Public -->
    <header class="w-full py-6 px-4 md:px-8 lg:px-16 flex justify-between items-center">
        <a href="home.php" class="text-2xl font-bold text-gradient">CosmoPedia</a>
        <nav>
            <ul class="flex gap-6 list-none m-0 p-0">
                <li><a href="home.php" class="text-white hover:text-blue-300 transition-colors">Beranda</a></li>
                <li><a href="home.php#galaksi-section"
                        class="text-white hover:text-blue-300 transition-colors">Galaksi</a></li>
                <li><a href="home.php#planet-section"
                        class="text-white hover:text-blue-300 transition-colors">Planet</a></li>
                <li><a href="about.php" class="text-white hover:text-blue-300 transition-colors">Tentang</a></li>
            </ul>
        </nav>
        <div class="flex gap-4">
            <a href="pages/login.php" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition-colors">
                Login
            </a>
            <a href="pages/register.php" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg transition-colors">
                Register
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center text-center">
        <div>
            <h1 class="text-6xl font-bold mb-6 text-gradient">CosmoPedia</h1>
            <p class="text-xl mb-8 text-gray-300">Jelajahi keindahan alam semesta dan temukan misteri kosmos</p>
            <a href="pages/login.php"
                class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 px-8 py-3 rounded-lg text-lg font-semibold transition-all">
                Mulai Eksplorasi
            </a>
        </div>
    </section>

    <!-- Galaksi Preview Section -->
    <section id="galaksi-section" class="py-20 min-h-screen">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4 text-gradient">Galaksi</h2>
            <p class="text-gray-300">Jelajahi galaksi-galaksi menakjubkan di alam semesta</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Preview cards untuk galaksi -->
            <div class="bg-slate-800 rounded-xl p-6 hover:bg-slate-700 transition-colors">
                <h3 class="text-xl font-semibold mb-3">Galaksi Bima Sakti</h3>
                <p class="text-gray-300 mb-4">Rumah bagi sistem tata surya kita...</p>
                <a href="pages/login.php" class="text-blue-400 hover:text-blue-300">Login untuk melihat detail →</a>
            </div>
            <!-- Tambahkan lebih banyak preview -->
        </div>
    </section>

    <!-- Planet Preview Section -->
    <section id="planet-section" class="py-20 min-h-screen bg-slate-900">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4 text-gradient">Planet</h2>
            <p class="text-gray-300">Temukan planet-planet dalam sistem tata surya</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Preview cards untuk planet -->
            <div class="bg-slate-800 rounded-xl p-6 hover:bg-slate-700 transition-colors">
                <h3 class="text-xl font-semibold mb-3">Jupiter</h3>
                <p class="text-gray-300 mb-4">Planet terbesar dalam tata surya...</p>
                <a href="pages/login.php" class="text-blue-400 hover:text-blue-300">Login untuk melihat detail →</a>
            </div>
            <!-- Tambahkan lebih banyak preview -->
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-800 py-8 text-center">
        <p>&copy; 2024 CosmoPedia. Explore the universe with us.</p>
    </footer>
</body>

</html>