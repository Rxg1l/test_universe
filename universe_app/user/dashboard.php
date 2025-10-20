<?php
session_start();

// Cegah akses tanpa login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../pages/login.php");
    exit;
}

// Jika admin akses dashboard user, redirect ke admin
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: ../admin.php");
    exit;
}

include '../config.php';
include '../classes/Database.php';
include '../classes/CosmicObject.php';

$db = new Database();
$cosmic = new CosmicObject($db);
$data = $cosmic->getAll();
$search_query = '';

try {
    $all_data = $cosmic->getAll(); 
    $data = $all_data;

    // Logika Pencarian
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search_query = htmlspecialchars($_GET['search']);
        $data = array_filter($all_data, function($item) use ($search_query) {
            $q = strtolower($search_query);
            return (
                stripos(strtolower($item['title']), $q) !== false ||
                stripos(strtolower($item['description']), $q) !== false
            );
        });
    }

} catch (Exception $e) {
    // Handle error
}

// Kelompokkan data
$planet = array_filter($data, function($item) {
    return $item['type'] === 'planet'; 
});

$galaxy = array_filter($data, function($item) {
    return $item['type'] === 'galaxy'; 
});

$phenomenon = array_filter($data, function($item) {
    return $item['type'] === 'phenomenon';    
});

$exoplanet = array_filter($data, function($item) {
    return $item['type'] === 'exoplanet';    
});

include '../header.php';
?>
<!-- HAPUS SEMUA KODE HTML DI BAWAH INI DAN GANTI DENGAN: -->

<style>
/* ====== VARIABLES & RESET ====== */
:root {
    --primary: #00b4d8;
    --secondary: #90e0ef;
    --accent: #0077b6;
    --dark: #0d1b2a;
    --darker: #000814;
    --text: #e2eafc;
    --text-light: #adb5bd;
    --card-bg: rgba(255, 255, 255, 0.05);
    --card-hover: rgba(255, 255, 255, 0.08);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: radial-gradient(circle at 20% 20%, var(--dark), var(--darker));
    color: var(--text);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    line-height: 1.6;
}

/* ====== HERO SECTION ====== */
.hero-section {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(135deg, rgba(0, 180, 216, 0.1) 0%, rgba(144, 224, 239, 0.05) 100%);
}

.hero-title {
    font-size: 3rem;
    background: linear-gradient(135deg, var(--secondary), var(--primary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
}

.hero-subtitle {
    font-size: 1.2rem;
    color: var(--text-light);
    max-width: 600px;
    margin: 0 auto 2rem;
}

/* ====== SEARCH SECTION ====== */
.search-section {
    max-width: 800px;
    margin: 0 auto 3rem;
    padding: 0 2rem;
}

.search-form {
    display: flex;
    gap: 1rem;
}

.search-input {
    flex: 1;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    border: 2px solid rgba(144, 224, 239, 0.2);
    background: rgba(255, 255, 255, 0.1);
    color: var(--text);
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: var(--secondary);
    box-shadow: 0 0 20px rgba(144, 224, 239, 0.3);
}

.search-btn {
    padding: 1rem 2rem;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 180, 216, 0.4);
}

/* ====== CONTENT SECTIONS ====== */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

.section-title {
    font-size: 2rem;
    color: var(--secondary);
    margin: 3rem 0 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid rgba(144, 224, 239, 0.3);
}

.section-icon {
    margin-right: 0.5rem;
}

/* ====== CARD GRID ====== */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.card {
    background: var(--card-bg);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid rgba(144, 224, 239, 0.1);
    backdrop-filter: blur(10px);
}

.card:hover {
    transform: translateY(-10px);
    background: var(--card-hover);
    border-color: rgba(144, 224, 239, 0.3);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
}

.card-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid rgba(144, 224, 239, 0.1);
}

.card-content {
    padding: 1.5rem;
}

.card-title {
    font-size: 1.3rem;
    color: var(--secondary);
    margin-bottom: 0.5rem;
}

.card-description {
    color: var(--text-light);
    font-size: 0.95rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.card-actions {
    display: flex;
    justify-content: flex-end;
}

.btn-view {
    background: rgba(144, 224, 239, 0.2);
    color: var(--secondary);
    padding: 0.5rem 1rem;
    border-radius: 8px;
    text-decoration: none;
    border: 1px solid rgba(144, 224, 239, 0.3);
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.btn-view:hover {
    background: rgba(144, 224, 239, 0.3);
    transform: translateY(-2px);
}

/* ====== EMPTY STATE ====== */
.empty-state {
    text-align: center;
    padding: 3rem;
    color: var(--text-light);
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

/* ====== FOOTER ====== */
.footer {
    background: rgba(13, 27, 42, 0.9);
    padding: 2rem;
    text-align: center;
    margin-top: 4rem;
    border-top: 1px solid rgba(144, 224, 239, 0.1);
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
}

.team-list {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin: 1rem 0;
    flex-wrap: wrap;
}

.team-member {
    color: var(--text-light);
    font-size: 0.9rem;
}

.copyright {
    color: var(--text-light);
    font-size: 0.8rem;
    margin-top: 1rem;
}

/* ====== RESPONSIVE DESIGN ====== */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }

    .search-form {
        flex-direction: column;
    }

    .card-grid {
        grid-template-columns: 1fr;
    }

    .team-list {
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <h1 class="hero-title">CosmoPedia</h1>
    <p class="hero-subtitle">Jelajahi keindahan alam semesta dan temukan misteri kosmos yang menakjubkan</p>
</section>

<!-- Search Section -->
<section class="search-section">
    <form method="GET" class="search-form">
        <input type="text" name="search" class="search-input"
            placeholder="Cari planet, galaksi, atau fenomena kosmik..." value="<?= $search_query; ?>">
        <button type="submit" class="search-btn">🔍 Cari</button>
    </form>
</section>

<!-- Main Content -->
<div class="container">
    <!-- Planets Section -->
    <h2 class="section-title" id="planet-section">
        <span class="section-icon">🪐</span>
        Planets
    </h2>
    <?php if (!empty($planet)): ?>
    <div class="card-grid">
        <?php foreach ($planet as $row): ?>
        <div class="card">
            <img src="../assets/images/<?= $row['image']; ?>" alt="<?= htmlspecialchars($row['title']); ?>"
                class="card-image">
            <div class="card-content">
                <h3 class="card-title"><?= htmlspecialchars($row['title']); ?></h3>
                <p class="card-description"><?= htmlspecialchars($row['description']); ?></p>
                <div class="card-actions">
                    <!-- PERBAIKAN: Gunakan id bukan title -->
                    <a href="../pages/view.php?id=<?= $row['id']; ?>" class="btn-view">👁️ View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Galaxies Section -->
    <h2 class="section-title" id="galaxy-section">
        <span class="section-icon">💫</span>
        Galaxies
    </h2>
    <?php if (!empty($galaxy)): ?>
    <div class="card-grid">
        <?php foreach ($galaxy as $row): ?>
        <div class="card">
            <img src="../assets/images/<?= $row['image']; ?>" alt="<?= htmlspecialchars($row['title']); ?>"
                class="card-image">
            <div class="card-content">
                <h3 class="card-title"><?= htmlspecialchars($row['title']); ?></h3>
                <p class="card-description"><?= htmlspecialchars($row['description']); ?></p>
                <div class="card-actions">
                    <a href="../pages/view.php?id=<?= $row['id']; ?>" class="btn-view">👁️ View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Exoplanet Section -->
    <h2 class="section-title">
        <span class="section-icon">🪐</span>
        Exoplanets
    </h2>
    <?php if (!empty($exoplanet)): ?>
    <div class="card-grid">
        <?php foreach ($exoplanet as $row): ?>
        <div class="card">
            <img src="../assets/images/<?= $row['image']; ?>" alt="<?= htmlspecialchars($row['title']); ?>"
                class="card-image">
            <div class="card-content">
                <h3 class="card-title"><?= htmlspecialchars($row['title']); ?></h3>
                <p class="card-description"><?= htmlspecialchars($row['description']); ?></p>
                <div class="card-actions">
                    <a href="../pages/view.php?id=<?= $row['id']; ?>" class="btn-view">👁️ View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Phenomenon Section -->
    <h2 class="section-title">
        <span class="section-icon">🌠</span>
        Cosmic Phenomenon
    </h2>
    <?php if (!empty($phenomenon)): ?>
    <div class="card-grid">
        <?php foreach ($phenomenon as $row): ?>
        <div class="card">
            <img src="../assets/images/<?= $row['image']; ?>" alt="<?= htmlspecialchars($row['title']); ?>"
                class="card-image">
            <div class="card-content">
                <h3 class="card-title"><?= htmlspecialchars($row['title']); ?></h3>
                <p class="card-description"><?= htmlspecialchars($row['description']); ?></p>
                <div class="card-actions">
                    <!-- PERBAIKAN: Gunakan id bukan title -->
                    <a href="../pages/view.php?id=<?= $row['id']; ?>" class="btn-view">👁️ View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-content">
        <h3>CosmoPedia</h3>
        <div class="team-list">
            <span class="team-member">[Bramida]</span>
            <span class="team-member">[Galicia]</span>
            <span class="team-member">[Blanca]</span>
            <span class="team-member">[Laniano]</span>
        </div>
        <p class="copyright">Explore the universe with us ✨</p>
    </div>
</footer>

</body>

</html>