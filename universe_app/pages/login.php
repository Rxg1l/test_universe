<?php
// pages/login.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config.php';
include '../classes/Database.php';

    // Jika sudah login, redirect berdasarkan role
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../admin.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
        exit();
    }

$error = '';

// Handle form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        // Cari user di database
        $query = "SELECT id, username, password, role FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            $error = 'Error preparing query: ' . $conn->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc(); // AMBIL DATA USER DI SINI
            
            // PERBAIKI: Cek apakah $user ada dan password verify
            if ($user && password_verify($password, $user['password'])) {
                // Login sukses - set session
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'] ?? 'user'; // Default ke user jika role tidak ada

                // Debug paths
echo "Session role: " . $_SESSION['role'] . "<br>";
echo "Redirecting to: ";
if ($_SESSION['role'] === 'admin') {
    echo "../admin.php<br>";
    header("Location: ../admin.php");
} else {
    echo "../user/dashboard.php<br>";
    header("Location: ../user/dashboard.php");
}
exit();
                
                // Redirect berdasarkan role
                if (($_SESSION['role'] === 'admin')) {
                    header("Location: ../admin.php");
                } else {
                    header("Location: ../dashboard.php");
                }
                exit();
            } else {
                $error = 'Username atau password salah!';
            }
        }
    } catch (Exception $e) {
        $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cosmic Portal</title>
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

    .login-container {
        width: 100%;
        max-width: 400px;
        padding: 20px;
    }

    .login-card {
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
    input[type="password"] {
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
    input[type="password"]:focus {
        outline: none;
        border-color: #90e0ef;
        box-shadow: 0 0 10px rgba(144, 224, 239, 0.3);
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        background: #90e0ef;
        color: #0d1b2a;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1rem;
        margin-top: 10px;
    }

    .btn-login:hover {
        background: #70d0e0;
        transform: translateY(-2px);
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

    .register-link {
        margin-top: 20px;
        color: #adb5bd;
        font-size: 0.9rem;
    }

    .register-link a {
        color: #90e0ef;
        text-decoration: none;
        font-weight: bold;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    .demo-credentials {
        background: rgba(144, 224, 239, 0.1);
        padding: 15px;
        border-radius: 8px;
        margin-top: 25px;
        border: 1px solid rgba(144, 224, 239, 0.3);
    }

    .demo-credentials h3 {
        color: #90e0ef;
        margin-bottom: 10px;
        font-size: 1rem;
    }

    .demo-credentials p {
        font-size: 0.8rem;
        color: #adb5bd;
        margin-bottom: 5px;
    }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">🌌</div>
            <h1>Cosmic Portal</h1>
            <p class="subtitle">Masuk ke Dashboard</p>

            <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required placeholder="Masukkan username"
                        value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password">
                </div>

                <button type="submit" class="btn-login">🚀 Masuk</button>
            </form>

            <div class="register-link">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>

            <div class="demo-credentials">
                <h3>Default Admin Account:</h3>
                <p><strong>Username:</strong> admin</p>
                <p><strong>Password:</strong> password</p>
                <p style="margin-top: 10px; font-size: 0.7rem; color: #6c757d;">
                    * User biasa akan diarahkan ke dashboard user
                </p>
            </div>
        </div>
    </div>
</body>

</html>