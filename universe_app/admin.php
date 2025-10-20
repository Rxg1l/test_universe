<?php
// admin.php
session_start();

// Redirect ke login jika belum login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: pages/login.php");
    exit();
}

// Jika user biasa akses admin, redirect ke dashboard user
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin') {
    header("Location: user/dashboard.php");
    exit;
}

include 'header.php';
include 'config.php';
include 'classes/Database.php';
include 'classes/CosmicObject.php';

// Inisialisasi database
$db = new Database();
$cosmic = new CosmicObject($db);

$data = $cosmic->getAll();
$search_query = '';

// Handle delete cosmic object action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($cosmic->delete($delete_id)) {
        $message = "Data berhasil dihapus!";
        $message_type = "success";
        header("Location: admin.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
        exit();
    } else {
        $message = "Gagal menghapus data!";
        $message_type = "error";
    }
}

// Handle delete user action
if (isset($_GET['delete_user'])) {
    $delete_user_id = intval($_GET['delete_user']);
    
    // Prevent admin from deleting themselves
    if ($delete_user_id == $_SESSION['user_id']) {
        $message = "Tidak dapat menghapus akun sendiri!";
        $message_type = "error";
    } else {
        try {
            $sql = "DELETE FROM users WHERE id = " . $delete_user_id;
            $result = $db->query($sql);
            if ($result) {
                $message = "User berhasil dihapus!";
                $message_type = "success";
            } else {
                $message = "Gagal menghapus user!";
                $message_type = "error";
            }
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = "error";
        }
    }
    header("Location: admin.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Handle role change
if (isset($_GET['change_role'])) {
    $user_id = intval($_GET['user_id']);
    $new_role = $db->escape($_GET['new_role']);
    
    // Prevent admin from changing their own role
    if ($user_id == $_SESSION['user_id']) {
        $message = "Tidak dapat mengubah role sendiri!";
        $message_type = "error";
    } else {
        try {
            $sql = "UPDATE users SET role = '$new_role' WHERE id = " . $user_id;
            $result = $db->query($sql);
            if ($result) {
                $message = "Role user berhasil diubah!";
                $message_type = "success";
            } else {
                $message = "Gagal mengubah role user!";
                $message_type = "error";
            }
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = "error";
        }
    }
    header("Location: admin.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Show message if exists
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = isset($_GET['type']) ? $_GET['type'] : 'success';
}

// Get all users dengan error handling
$users = [];
$users_error = null;

try {
    // Get all cosmic data
    $all_data = $cosmic->getAll(); 
    $data = $all_data;

    // Search logic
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

    // Get all users menggunakan MySQLi
    $sql = "SELECT * FROM users ORDER BY created_at DESC";
    $result = $db->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }

} catch (Exception $e) {
    $users_error = "Error mengambil data: " . $e->getMessage();
}

// Categorize cosmic data dengan error handling
$planet = $galaxy = $phenomenon = $exoplanet = [];

if (!empty($data)) {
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
}
?>

<style>
/* (CSS yang sudah ada tetap dipertahankan) */
body {
    background: radial-gradient(circle at 20% 20%, #0d1b2a, #000814);
    font-family: 'Poppins', sans-serif;
    color: #fff;
}

.search-form {
    margin-bottom: 30px;
    display: flex;
    gap: 10px;
}

.search-form input[type="text"] {
    flex-grow: 1;
    padding: 10px 15px;
    border-radius: 8px;
    border: 1px solid rgba(144, 224, 239, 0.2);
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
}

.search-form button {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    background: #90e0ef;
    color: #0d1b2a;
    font-weight: bold;
    cursor: pointer;
}

.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
    position: relative;
}

.card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
}

.card h3 {
    color: #90e0ef;
    margin: 10px 0 5px;
}

.card p {
    color: #adb5bd;
    font-size: 0.9rem;
}

.card-actions {
    margin-top: 15px;
    display: flex;
    justify-content: center;
    gap: 10px;
}

.btn {
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: bold;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-view {
    background: #90e0ef;
    color: #0d1b2a;
}

.btn-edit {
    background: #ffd166;
    color: #0d1b2a;
}

.btn-delete {
    background: #ef476f;
    color: white;
}

.btn-add {
    background: #06d6a0;
    color: #0d1b2a;
}

.btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

.alert {
    padding: 12px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: bold;
}

.alert-success {
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid #2ecc71;
}

.alert-error {
    background: rgba(231, 76, 60, 0.2);
    color: #e74c3c;
    border: 1px solid #e74c3c;
}

/* New Styles for User Management */
.admin-section {
    margin: 40px 0;
    padding: 20px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    border: 1px solid rgba(144, 224, 239, 0.1);
}

.section-title {
    color: #90e0ef;
    font-size: 1.8rem;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(144, 224, 239, 0.3);
}

.users-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.users-table th,
.users-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid rgba(144, 224, 239, 0.1);
}

.users-table th {
    background: rgba(144, 224, 239, 0.1);
    color: #90e0ef;
    font-weight: bold;
}

.users-table tr:hover {
    background: rgba(255, 255, 255, 0.05);
}

.role-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
}

.role-admin {
    background: #ef476f;
    color: white;
}

.role-user {
    background: #118ab2;
    color: white;
}

.btn-role {
    background: #ffd166;
    color: #0d1b2a;
    padding: 4px 8px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.8rem;
}

.btn-role:hover {
    background: #ffb400;
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #adb5bd;
}

.empty-state .icon {
    font-size: 3rem;
    margin-bottom: 10px;
    opacity: 0.5;
}

.admin-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.05);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    border: 1px solid rgba(144, 224, 239, 0.1);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: #90e0ef;
    margin-bottom: 5px;
}

.stat-label {
    color: #adb5bd;
    font-size: 0.9rem;
}
</style>

<div class="container">
    <h1>🌌 Admin Dashboard - CosmoPedia</h1>

    <!-- Display Messages -->
    <?php if (isset($message)): ?>
    <div class="alert alert-<?= $message_type === 'success' ? 'success' : 'error'; ?>">
        <?= htmlspecialchars($message); ?>
    </div>
    <?php endif; ?>

    <!-- Database Error Message -->
    <?php if ($users_error): ?>
    <div class="alert alert-error">
        <?= $users_error ?><br>
        <small>Pastikan tabel 'users' sudah ada di database.</small>
    </div>
    <?php endif; ?>

    <!-- Admin Statistics -->
    <div class="admin-stats">
        <div class="stat-card">
            <div class="stat-number"><?= count($all_data ?? []) ?></div>
            <div class="stat-label">Total Konten</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= count($users) ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= count($planet) ?></div>
            <div class="stat-label">Planet</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= count($galaxy) ?></div>
            <div class="stat-label">Galaksi</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="margin: 20px 0; display: flex; gap: 10px;">
        <a href="pages/create.php" class="btn btn-add">➕ Tambah Konten Baru</a>
        <a href="user/dashboard.php" class="btn btn-view">👀 Lihat User Site</a>
    </div>

    <!-- Search Form -->
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Cari Planet atau Galaksi..." value="<?= $search_query; ?>">
        <button type="submit">Cari</button>
    </form>

    <!-- User Management Section -->
    <section class="admin-section">
        <h2 class="section-title">👥 Kelola Users</h2>

        <?php if (!empty($users_error)): ?>
        <div class="alert alert-error"><?= $users_error ?></div>
        <?php elseif (empty($users)): ?>
        <div class="empty-state">
            <div class="icon">👥</div>
            <p>Belum ada user yang terdaftar.</p>
        </div>
        <?php else: ?>
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td>#<?= $user['id'] ?></td>
                    <td>
                        <?= htmlspecialchars($user['username']) ?>
                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                        <span style="color: #90e0ef; font-size: 0.8rem;">(Anda)</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($user['email'] ?? 'N/A') ?></td>
                    <td>
                        <span class="role-badge role-<?= $user['role'] ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($user['created_at'] ?? 'now')) ?></td>
                    <td>
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <?php if ($user['role'] === 'user'): ?>
                        <a href="?change_role=1&user_id=<?= $user['id'] ?>&new_role=admin" class="btn-role"
                            onclick="return confirm('Jadikan <?= htmlspecialchars($user['username']) ?> sebagai Admin?')">
                            ⬆️ Jadikan Admin
                        </a>
                        <?php else: ?>
                        <a href="?change_role=1&user_id=<?= $user['id'] ?>&new_role=user" class="btn-role"
                            onclick="return confirm('Jadikan <?= htmlspecialchars($user['username']) ?> sebagai User?')">
                            ⬇️ Jadikan User
                        </a>
                        <?php endif; ?>
                        <a href="?delete_user=<?= $user['id'] ?>" class="btn btn-delete"
                            onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($user['username']) ?>?')">
                            🗑️ Hapus
                        </a>
                        <?php else: ?>
                        <span style="color: #adb5bd; font-size: 0.8rem;">Tidak tersedia</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>

    <!-- Cosmic Objects Management -->
    <section class="admin-section">
        <h2 class="section-title" id="planet-section">🪐 Planets</h2>
        <?php if (!empty($planet)): ?>
        <div class="card-grid">
            <?php foreach ($planet as $row): ?>
            <div class="card">
                <img src="assets/images/<?= $row['image'];?>" alt="Cosmic illustration">
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['title']); ?></h3>
                    <p><?= htmlspecialchars($row['description']); ?></p>
                </div>
                <div class="card-actions">
                    <a href="pages/view.php?id=<?= $row['id']; ?>" class="btn btn-view">👁️ View</a>
                    <a href="pages/edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                    <a href="admin.php?delete_id=<?= $row['id']; ?>" class="btn btn-delete"
                        onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['title']); ?>?')">🗑️
                        Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="icon">🪐</div>
            <p>Tidak ada data planet.</p>
        </div>
        <?php endif; ?>
    </section>

    <section class="admin-section">
        <h2 class="section-title" id="galaxy-section">💫 Galaxies</h2>
        <?php if (!empty($galaxy)): ?>
        <div class="card-grid">
            <?php foreach ($galaxy as $row): ?>
            <div class="card">
                <img src="assets/images/<?= $row['image'];?>" alt="Cosmic illustration">
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['title']); ?></h3>
                    <p><?= htmlspecialchars($row['description']); ?></p>
                </div>
                <div class="card-actions">
                    <a href="pages/view.php?id=<?= $row['id']; ?>" class="btn btn-view">👁️ View</a>
                    <a href="pages/edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                    <a href="admin.php?delete_id=<?= $row['id']; ?>" class="btn btn-delete"
                        onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['title']); ?>?')">🗑️
                        Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="icon">💫</div>
            <p>Tidak ada data galaksi.</p>
        </div>
        <?php endif; ?>
    </section>

    <section class="admin-section">
        <h2 class="section-title">🌠 Cosmic Phenomenon</h2>
        <?php if (!empty($phenomenon)): ?>
        <div class="card-grid">
            <?php foreach ($phenomenon as $row): ?>
            <div class="card">
                <img src="assets/images/<?= $row['image'];?>" alt="Cosmic illustration">
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['title']); ?></h3>
                    <p><?= htmlspecialchars($row['description']); ?></p>
                </div>
                <div class="card-actions">
                    <a href="pages/view.php?id=<?= $row['id']; ?>" class="btn btn-view">👁️ View</a>
                    <a href="pages/edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                    <a href="admin.php?delete_id=<?= $row['id']; ?>" class="btn btn-delete"
                        onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['title']); ?>?')">🗑️
                        Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="icon">🌠</div>
            <p>Tidak ada data fenomena kosmik.</p>
        </div>
        <?php endif; ?>
    </section>

    <section class="admin-section">
        <h2 class="section-title">🪐 Exoplanets</h2>
        <?php if (!empty($exoplanet)): ?>
        <div class="card-grid">
            <?php foreach ($exoplanet as $row): ?>
            <div class="card">
                <img src="assets/images/<?= $row['image'];?>" alt="Cosmic illustration">
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['title']); ?></h3>
                    <p><?= htmlspecialchars($row['description']); ?></p>
                </div>
                <div class="card-actions">
                    <a href="pages/view.php?id=<?= $row['id']; ?>" class="btn btn-view">👁️ View</a>
                    <a href="pages/edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                    <a href="admin.php?delete_id=<?= $row['id']; ?>" class="btn btn-delete"
                        onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['title']); ?>?')">🗑️
                        Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="icon">🪐</div>
            <p>Tidak ada data exoplanet.</p>
        </div>
        <?php endif; ?>
    </section>
</div>

<?php include 'footer.php'; ?>