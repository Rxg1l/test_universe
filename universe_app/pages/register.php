<?php
// pages/register.php
session_start();
include '../config.php';
include '../classes/Database.php';

// Jika sudah login, redirect ke admin
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: ../admin.php");
    exit();
}

$error = '';
$success = '';

// Handle form register
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    
    // Validasi
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } elseif (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak sesuai!';
    } else {
        try {
            $db = new Database();
            $conn = $db->getConnection();
            
            // Cek apakah username sudah ada
            $check_query = "SELECT id FROM users WHERE username = ?";
            $stmt = $conn->prepare($check_query);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $error = 'Username sudah digunakan!';
            } else {
                // Insert user baru
                $insert_query = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')";
                $stmt = $conn->prepare($insert_query);
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt->bind_param("sss", $username, $hashed_password, $email);
                
                if ($stmt->execute()) {
                    $success = 'Registrasi berhasil! Silakan login.';
                } else {
                    $error = 'Gagal menyimpan data!';
                }
            }
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan sistem!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Cosmic Portal</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: radial-gradient(circle at 20% 20%, #0d1b2a, #000814);
        font-family: 'Poppins', sans-serif;
        color: #fff;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .register-container {
        width: 100%;
        max-width: 450px;
        padding: 20px;
    }

    .register-card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 40px 30px;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
        text-align: center;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(144, 224, 239, 0.1);
    }

    .logo {
        font-size: 3rem;
        margin-bottom: 20px;
    }

    h1 {
        color: #90e0ef;
        margin-bottom: 10px;
        font-size: 1.8rem;
    }

    .subtitle {
        color: #adb5bd;
        margin-bottom: 30px;
        font-size: 0.9rem;
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #90e0ef;
        font-weight: bold;
        font-size: 0.9rem;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"] {
        width: 100%;
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid rgba(144, 224, 239, 0.3);
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="email"]:focus {
        outline: none;
        border-color: #90e0ef;
        box-shadow: 0 0 10px rgba(144, 224, 239, 0.3);
    }

    .btn-register {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        background: #4cc9f0;
        color: #0d1b2a;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1rem;
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .btn-register:hover {
        background: #3ab9e0;
        transform: translateY(-2px);
    }

    .login-link {
        margin-top: 20px;
        color: #adb5bd;
    }

    .login-link a {
        color: #90e0ef;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    .error-message {
        background: rgba(231, 76, 60, 0.2);
        color: #e74c3c;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #e74c3c;
        font-size: 0.9rem;
    }

    .success-message {
        background: rgba(46, 204, 113, 0.2);
        color: #2ecc71;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #2ecc71;
        font-size: 0.9rem;
    }

    .password-requirements {
        background: rgba(144, 224, 239, 0.1);
        padding: 15px;
        border-radius: 8px;
        margin-top: 10px;
        border: 1px solid rgba(144, 224, 239, 0.3);
    }

    .password-requirements h3 {
        color: #90e0ef;
        margin-bottom: 10px;
        font-size: 1rem;
    }

    .password-requirements ul {
        text-align: left;
        color: #adb5bd;
        font-size: 0.8rem;
        padding-left: 20px;
    }

    .password-requirements li {
        margin-bottom: 5px;
    }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-card">
            <div class="logo">🌠</div>
            <h1>Daftar Akun Baru</h1>
            <p class="subtitle">Buat akun untuk mengakses Cosmic Portal</p>

            <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="success-message">
                <?= htmlspecialchars($success); ?>
                <br>
                <a href="login.php" style="color: #2ecc71; font-weight: bold;">Klik di sini untuk login</a>
            </div>
            <?php endif; ?>

            <?php if (!$success): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required
                        placeholder="Masukkan username (min. 3 karakter)"
                        value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email (Opsional):</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email"
                        value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required
                        placeholder="Masukkan password (min. 6 karakter)">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        placeholder="Ulangi password">
                </div>

                <button type="submit" class="btn-register">✨ Daftar Sekarang</button>
            </form>

            <div class="password-requirements">
                <h3>Persyaratan Password:</h3>
                <ul>
                    <li>Minimal 6 karakter</li>
                    <li>Disarankan kombinasi huruf dan angka</li>
                </ul>
            </div>
            <?php endif; ?>

            <div class="login-link">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>
</body>

</html>