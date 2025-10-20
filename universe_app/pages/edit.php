<?php
// pages/edit.php
session_start();

// Cek admin access
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include '../config.php';
include '../classes/Database.php';
include '../classes/CosmicObject.php';

$db = new Database();
$cosmic = new CosmicObject($db);

// Get data berdasarkan ID
$id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id)) {
    header("Location: ../admin.php?message=ID+tidak+valid&type=error");
    exit();
}

$data = $cosmic->getById($id);

if (!$data) {
    header("Location: ../admin.php?message=Data+tidak+ditemukan&type=error");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    $image = $_POST['image'] ?? '';
    
    if ($cosmic->update($id, $title, $type, $description, $image)) {
        header("Location: ../admin.php?message=Data+berhasil+diupdate&type=success");
        exit();
    } else {
        header("Location: ../admin.php?message=Gagal+update+data&type=error");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?= htmlspecialchars($data['title']); ?> - CosmoPedia</title>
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
        --success: #38b000;
        --danger: #ef476f;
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
        padding: 2rem 2rem;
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
        font-size: 2.5rem;
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .hero-subtitle {
        color: var(--text-light);
        font-size: 1.1rem;
    }

    /* ====== FORM SECTION ====== */
    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .form-section {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 2.5rem;
        margin: 2rem 0 4rem 0;
        border: 1px solid rgba(144, 224, 239, 0.1);
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .form-title {
        color: var(--secondary);
        font-size: 1.8rem;
        margin-bottom: 2rem;
        text-align: center;
        padding-bottom: 1rem;
        border-bottom: 2px solid rgba(144, 224, 239, 0.3);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        color: var(--secondary);
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 1rem;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 1rem 1.2rem;
        background: rgba(255, 255, 255, 0.08);
        border: 2px solid rgba(144, 224, 239, 0.2);
        border-radius: 12px;
        color: var(--text);
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--secondary);
        background: rgba(255, 255, 255, 0.12);
        box-shadow: 0 0 20px rgba(144, 224, 239, 0.2);
    }

    .form-textarea {
        height: 120px;
        resize: vertical;
        line-height: 1.5;
    }

    .form-select {
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(144, 224, 239, 0.1);
    }

    .btn {
        padding: 1rem 2rem;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 180, 216, 0.4);
    }

    .btn-secondary {
        background: rgba(144, 224, 239, 0.2);
        color: var(--secondary);
        border: 1px solid rgba(144, 224, 239, 0.3);
    }

    .btn-secondary:hover {
        background: rgba(144, 224, 239, 0.3);
        transform: translateY(-2px);
    }

    .current-image {
        margin-top: 1rem;
        text-align: center;
    }

    .current-image img {
        max-width: 200px;
        border-radius: 12px;
        border: 2px solid rgba(144, 224, 239, 0.3);
    }

    .image-filename {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-top: 0.5rem;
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
        .nav-content {
            flex-direction: column;
            gap: 1rem;
        }

        .hero-title {
            font-size: 2rem;
        }

        .form-section {
            padding: 1.5rem;
            margin: 1rem 0 2rem 0;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-content">
            <a href="../admin.php" class="logo">
                <span>🌌</span>
                <span>CosmoPedia</span>
            </a>
            <div class="nav-actions">
                <a href="../admin.php" class="btn-back">← Kembali ke Admin</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="type-badge">
            <?= strtoupper(htmlspecialchars($data['type'])); ?>
        </div>
        <h1 class="hero-title">Edit <?= htmlspecialchars($data['title']); ?></h1>
        <p class="hero-subtitle">Update informasi objek kosmik</p>
    </section>

    <!-- Form Section -->
    <div class="container">
        <div class="form-section">
            <h2 class="form-title">📝 Form Edit Data</h2>

            <form method="POST">
                <div class="form-group">
                    <label for="title" class="form-label">🪐 Judul Objek</label>
                    <input type="text" id="title" name="title" class="form-input"
                        value="<?= htmlspecialchars($data['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="type" class="form-label">📊 Tipe Objek</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="planet" <?= $data['type'] === 'planet' ? 'selected' : ''; ?>>🪐 Planet</option>
                        <option value="galaxy" <?= $data['type'] === 'galaxy' ? 'selected' : ''; ?>>🌌 Galaksi</option>
                        <option value="phenomenon" <?= $data['type'] === 'phenomenon' ? 'selected' : ''; ?>>🌠 Fenomena
                            Kosmik</option>
                        <option value="object" <?= $data['type'] === 'object' ? 'selected' : ''; ?>>⭐ Objek Lain
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">📖 Deskripsi</label>
                    <textarea id="description" name="description" class="form-textarea"
                        required><?= htmlspecialchars($data['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image" class="form-label">🖼️ Nama File Gambar</label>
                    <input type="text" id="image" name="image" class="form-input"
                        value="<?= htmlspecialchars($data['image']); ?>" required>

                    <!-- Current Image Preview -->
                    <div class="current-image">
                        <p class="image-filename">File saat ini: <?= htmlspecialchars($data['image']); ?></p>
                        <?php
                        $base_url = 'http://localhost/universe_app';
                        $image_url = $base_url . '/assets/images/' . $data['image'];
                        ?>
                        <img src="<?= $image_url; ?>" alt="Current Image" onerror="this.style.display='none'">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="../admin.php" class="btn btn-secondary">❌ Batal</a>
                    <button type="submit" class="btn btn-primary">💾 Update Data</button>
                </div>
            </form>
        </div>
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