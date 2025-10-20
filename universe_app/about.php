<?php
session_start();
// Include file konfigurasi dan header/footer Anda
include 'config.php';
include 'header.php'; // Asumsi header.php menyediakan navigasi

// Cek autentikasi di sini jika diperlukan
// if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
?>

<style>
/* Anda bisa menyertakan CSS tambahan di sini jika perlu */
.about-content {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    padding: 30px;
    margin-top: 20px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
}

.about-content h2 {
    color: #90e0ef;
    margin-bottom: 15px;
}

.about-content p {
    color: #adb5bd;
    line-height: 1.6;
    margin-bottom: 15px;
}
</style>

<div class="container">
    <h2>🚀 Tentang CosmoPedia</h2>
    <div class="about-content">
        <h2>Visi Kami</h2>
        <p>CosmoPedia didirikan dengan tujuan untuk menjadi sumber informasi utama bagi para penggemar astronomi dan
            kosmos. Kami bertekad menyajikan data objek kosmik yang akurat dan terperbarui, mulai dari planet terdekat
            hingga galaksi terjauh.</p>

        <h2>Teknologi</h2>
        <p>Aplikasi ini dibangun menggunakan tumpukan teknologi modern: PHP, MySQL (melalui class Database), dan desain
            antarmuka responsif yang menawan. Kami fokus pada kecepatan dan kemudahan akses data.</p>

        <h2>Kontributor</h2>
        <p>Proyek ini dikembangkan oleh tim kecil yang bersemangat dalam ilmu ruang angkasa. Kami berterima kasih kepada
            semua kontributor dan pengguna yang membantu menjaga keakuratan dan perkembangan CosmoPedia.</p>

        <p style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: #90e0ef; text-decoration: none;">← Kembali ke Beranda</a>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>