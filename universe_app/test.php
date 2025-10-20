<?php
// test_image.php
$test_images = [
    'saturnus.jpeg',
    'jupiter.jpg', 
    'mars.jpeg'
];

foreach ($test_images as $image) {
    $url = 'http://localhost/universe_app/assets/images/' . $image;
    $headers = @get_headers($url);
    
    if ($headers && strpos($headers[0], '200')) {
        echo "✅ $image - ACCESSIBLE<br>";
        echo "<img src='$url' width='100' style='border: 2px solid green;'><br><br>";
    } else {
        echo "❌ $image - NOT ACCESSIBLE<br>";
        echo "URL: $url<br><br>";
    }
}
?>