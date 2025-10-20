<?php
// pages/view.php
session_start();

// Cek session login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config.php';
include '../classes/Database.php';
include '../classes/CosmicObject.php';

$db = new Database();
$cosmic = new CosmicObject($db);

// Validasi ID
$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (empty($id)) {
    header("Location: dashboard.php?message=ID+tidak+valid&type=error");
    exit();
}

$data = $cosmic->getByTitle($id);

if (!$data) {
    header("Location: dashboard.php?message=Data+tidak+ditemukan&type=error");
    exit();
}

// Debug sementara
error_log("=== VIEW.PH DEBUG ===");
error_log("ID Parameter: " . $id);
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
error_log("Full URL: " . $_SERVER['REQUEST_URI']);

$data = $cosmic->getById($id);
error_log("Data Found: " . ($data ? 'YES' : 'NO'));

if ($data) {
    error_log("Data Type: " . $data['type']);
    error_log("Data Title: " . $data['title']);
} else {
    error_log("No data found for ID: " . $id);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title']); ?> - CosmoPedia</title>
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

    /* ====== NAVIGATION ====== */
    .navbar {
        background: rgba(13, 27, 42, 0.9);
        backdrop-filter: blur(10px);
        padding: 1rem 2rem;
        border-bottom: 1px solid rgba(144, 224, 239, 0.1);
    }

    .nav-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--secondary);
        text-decoration: none;
    }

    .nav-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .btn-back {
        background: rgba(144, 224, 239, 0.2);
        color: var(--secondary);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        border: 1px solid rgba(144, 224, 239, 0.3);
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-back:hover {
        background: rgba(144, 224, 239, 0.3);
        transform: translateY(-2px);
    }

    /* ====== HERO SECTION ====== */
    .hero-section {
        text-align: center;
        padding: 3rem 2rem;
        background: linear-gradient(135deg, rgba(0, 180, 216, 0.1) 0%, rgba(144, 224, 239, 0.05) 100%);
    }

    .type-badge {
        display: inline-block;
        background: rgba(144, 224, 239, 0.2);
        color: var(--secondary);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        border: 1px solid rgba(144, 224, 239, 0.3);
    }

    .hero-title {
        font-size: 3rem;
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
    }

    /* ====== CONTENT SECTION ====== */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin: 3rem 0;
    }

    .image-section {
        text-align: center;
    }

    .cosmic-image {
        width: 100%;
        max-width: 500px;
        height: 400px;
        object-fit: cover;
        border-radius: 16px;
        border: 2px solid rgba(144, 224, 239, 0.3);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .info-section {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 2rem;
        border: 1px solid rgba(144, 224, 239, 0.1);
        backdrop-filter: blur(10px);
    }

    .info-title {
        color: var(--secondary);
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid rgba(144, 224, 239, 0.3);
    }

    .description {
        color: var(--text-light);
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 2rem;
    }

    .details-grid {
        display: grid;
        gap: 1rem;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        border: 1px solid rgba(144, 224, 239, 0.1);
    }

    .detail-label {
        color: var(--secondary);
        font-weight: bold;
    }

    .detail-value {
        color: var(--text-light);
    }

    /* ====== RELATED SECTION ====== */
    .related-section {
        margin: 4rem 0;
    }

    .section-title {
        font-size: 2rem;
        color: var(--secondary);
        margin-bottom: 2rem;
        text-align: center;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .related-card {
        background: var(--card-bg);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid rgba(144, 224, 239, 0.1);
        backdrop-filter: blur(10px);
    }

    .related-card:hover {
        transform: translateY(-5px);
        border-color: rgba(144, 224, 239, 0.3);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    }

    .related-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .related-content {
        padding: 1.5rem;
    }

    .related-title {
        color: var(--secondary);
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }

    .related-description {
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 1rem;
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
        display: inline-block;
    }

    .btn-view:hover {
        background: rgba(144, 224, 239, 0.3);
        transform: translateY(-2px);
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
        .content-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .hero-title {
            font-size: 2rem;
        }

        .nav-content {
            flex-direction: column;
            gap: 1rem;
        }

        .related-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-content">
            <a href="../user/dashboard.php" class="logo">
                <span>🌌</span>
                <span>CosmoPedia</span>
            </a>
            <div class="nav-actions">
                <a href="../user/dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="type-badge">
            <?= strtoupper(htmlspecialchars($data['type'])); ?>
        </div>
        <h1 class="hero-title"><?= htmlspecialchars($data['title']); ?></h1>
    </section>

    <!-- Main Content -->
    <div class="container">
        <div class="content-grid">
            <!-- Image Section -->
            <div class="image-section">
                <?php
                $base_url = 'http://localhost/universe_app';
                $image_url = $base_url . '/assets/images/' . $data['image'];
                ?>
                <img src="<?= $image_url; ?>" alt="<?= htmlspecialchars($data['title']); ?>" class="cosmic-image">
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <h2 class="info-title">📖 Deskripsi</h2>
                <p class="description"><?= htmlspecialchars($data['description']); ?></p>

                <h2 class="info-title">📊 Informasi</h2>
                <div class="details-grid">
                    <div class="detail-item">
                        <span class="detail-label">Jenis:</span>
                        <span class="detail-value"><?= htmlspecialchars($data['type']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Nama:</span>
                        <span class="detail-value"><?= htmlspecialchars($data['title']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Objects Section -->
        <?php
        // Get related objects (same type)
        $all_data = $cosmic->getAll();
        $related = array_filter($all_data, function($item) use ($data) {
            return $item['type'] === $data['type'] && $item['title'] !== $data['title'];
        });
        
        // Limit to 3 related items
        $related = array_slice($related, 0, 3);
        ?>

        <?php if (!empty($related)): ?>
        <section class="related-section">
            <h2 class="section-title">🔭 Objek Terkait</h2>
            <div class="related-grid">
                <?php foreach ($related as $item): ?>
                <div class="related-card">
                    <img src="../assets/images/<?= $item['image']; ?>" alt="<?= htmlspecialchars($item['title']); ?>"
                        class="related-image">
                    <div class="related-content">
                        <h3 class="related-title"><?= htmlspecialchars($item['title']); ?></h3>
                        <p class="related-description">
                            <?= strlen($item['description']) > 100 ? 
                                substr(htmlspecialchars($item['description']), 0, 100) . '...' : 
                                htmlspecialchars($item['description']); ?>
                        </p>
                        <a href="view.php?id=<?= urlencode($item['title']); ?>" class="btn-view">Lihat Detail</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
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