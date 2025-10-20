<?php
// pages/create.php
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

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    $image = 'default.jpg'; // Default image
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/';
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $image_path = $upload_dir . $image_name;
        
        // Check if upload directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Check file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        
        if (in_array($file_extension, $allowed_types)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                $image = $image_name;
            } else {
                $error_message = "Gagal mengupload gambar!";
            }
        } else {
            $error_message = "Format file tidak didukung! Hanya JPG, PNG, GIF yang diizinkan.";
        }
    }
    
    if (empty($error_message)) {
        // Generate ID yang unik
        $id = uniqid();
        
        // PERBAIKAN: Urutan parameter yang benar
        if ($cosmic->create($id, $type, $title, $description, $image)) {
            $success_message = "Konten berhasil ditambahkan!";
            // Clear form
            $_POST = [];
        } else {
            $error_message = "Gagal menambahkan konten!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Konten Baru - CosmoPedia</title>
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
    .form-textarea,
    .form-file {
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
    .form-textarea:focus,
    .form-file:focus {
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

    .form-file {
        cursor: pointer;
    }

    .form-file::file-selector-button {
        background: var(--secondary);
        color: var(--dark);
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        margin-right: 1rem;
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

    .file-info {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    /* ====== ALERT MESSAGES ====== */
    .alert {
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        font-weight: 600;
        border: 1px solid;
    }

    .alert-success {
        background: rgba(56, 176, 0, 0.2);
        color: var(--success);
        border-color: var(--success);
    }

    .alert-error {
        background: rgba(239, 71, 111, 0.2);
        color: var(--danger);
        border-color: var(--danger);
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
        <h1 class="hero-title">Tambah Konten Baru</h1>
        <p class="hero-subtitle">Tambahkan objek kosmik baru ke dalam database</p>
    </section>

    <!-- Form Section -->
    <div class="container">
        <div class="form-section">
            <!-- Alert Messages -->
            <?php if ($success_message): ?>
            <div class="alert alert-success">✅ <?= $success_message ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
            <div class="alert alert-error">❌ <?= $error_message ?></div>
            <?php endif; ?>

            <h2 class="form-title">📝 Form Tambah Data</h2>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title" class="form-label">🪐 Judul Objek</label>
                    <input type="text" id="title" name="title" class="form-input"
                        value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                        placeholder="Contoh: Bima Sakti, Mars, Black Hole..." required>
                </div>

                <div class="form-group">
                    <label for="type" class="form-label">📊 Tipe Objek</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="">Pilih Tipe Objek</option>
                        <option value="planet" <?= ($_POST['type'] ?? '') === 'planet' ? 'selected' : '' ?>>🪐 Planet
                        </option>
                        <option value="galaxy" <?= ($_POST['type'] ?? '') === 'galaxy' ? 'selected' : '' ?>>🌌 Galaksi
                        </option>
                        <option value="phenomenon" <?= ($_POST['type'] ?? '') === 'phenomenon' ? 'selected' : '' ?>>🌠
                            Fenomena Kosmik</option>
                        <option value="exoplanet" <?= ($_POST['type'] ?? '') === 'exoplanet' ? 'selected' : '' ?>>🪐
                            Exoplanet</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">📖 Deskripsi</label>
                    <textarea id="description" name="description" class="form-textarea"
                        placeholder="Deskripsikan objek kosmik ini secara detail..."
                        required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image" class="form-label">🖼️ Gambar</label>
                    <input type="file" id="image" name="image" class="form-file" accept="image/*">
                    <div class="file-info">
                        📎 Format yang didukung: JPG, PNG, GIF<br>
                        💡 Ukuran maksimal: 2MB
                    </div>
                </div>

                <div class="form-actions">
                    <a href="../admin.php" class="btn btn-secondary">❌ Batal</a>
                    <button type="submit" class="btn btn-primary">🚀 Tambah Data</button>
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

    <script>
    // Preview image sebelum upload
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const fileInfo = document.querySelector('.file-info');
            fileInfo.innerHTML = `
                📎 File: ${file.name}<br>
                💾 Size: ${(file.size / 1024 / 1024).toFixed(2)} MB<br>
                📄 Type: ${file.type}
            `;
        }
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const type = document.getElementById('type').value;
        const description = document.getElementById('description').value.trim();

        if (!title || !type || !description) {
            e.preventDefault();
            alert('Harap lengkapi semua field yang wajib diisi!');
            return false;
        }
    });
    </script>
</body>

</html>