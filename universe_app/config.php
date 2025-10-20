<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'universe_db');

// Function helper yang lebih reliable
function getPlanetLink() {  $current_file = $_SERVER['PHP_SELF'];
    echo "<!-- Debug: Current file: $current_file -->";
    
    // Jika sedang di admin area
    if (basename($current_file) === 'admin.php') {
        return 'user/dashboard.php#planet-section';
    }
    // Jika sedang di user dashboard
    elseif (basename($current_file) === 'dashboard.php' && strpos($current_file, 'user') !== false) {
        return 'dashboard.php#planet-section';
    }
    // Jika di home atau halaman root lainnya
    else {
        return 'user/dashboard.php#planet-section';
    }
    
}

function getGalaxyLink() {
    $current_file = $_SERVER['PHP_SELF'];
    
    // Jika sedang di admin area
    if (basename($current_file) === 'admin.php') {
        return 'user/dashboard.php#galaksi-section';
    }
    // Jika sedang di user dashboard
    elseif (basename($current_file) === 'dashboard.php' && strpos($current_file, 'user') !== false) {
        return 'dashboard.php#galaksi-section';
    }
    // Jika di home atau halaman root lainnya
    else {
        return 'user/dashboard.php#galaksi-section';
    }
}
?>