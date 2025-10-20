<?php
// debug_path.php
echo "<h3>🔍 Debug Path Information</h3>";
echo "Current file: " . $_SERVER['PHP_SELF'] . "<br>";
echo "Document root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "HTTP Host: " . $_SERVER['HTTP_HOST'] . "<br>";

$test_links = [
    'about.php' => 'About page',
    'index.php' => 'Home page', 
    'pages/login.php' => 'Login page'
];

foreach ($test_links as $link => $desc) {
    echo "<div>";
    echo "<strong>$desc:</strong> ";
    echo "<a href='$link'>$link</a> - ";
    echo file_exists($link) ? '✅ EXISTS' : '❌ NOT FOUND';
    echo "</div>";
}
?>