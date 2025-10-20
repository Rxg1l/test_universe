<?php
// debug_getByTitle.php
include 'config.php';
include 'classes/Database.php';
include 'classes/CosmicObject.php';

$db = new Database();
$cosmic = new CosmicObject($db);

echo "<h3>🔍 Debug getByTitle Method</h3>";

// Test different search terms
$search_terms = ['saturn', 'Saturn', 'saturnus', 'Saturnus', 'uranus', 'Uranus'];

foreach ($search_terms as $term) {
    $result = $cosmic->getByTitle($term);
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 5px;'>";
    echo "<strong>Searching for: '$term'</strong><br>";
    
    if ($result) {
        echo "✅ FOUND: ";
        echo "ID: " . $result['id'] . ", Title: '" . $result['title'] . "', Image: " . $result['image'];
    } else {
        echo "❌ NOT FOUND";
    }
    echo "</div>";
}

// Show all data to see exact titles
echo "<h4>All Data in Database:</h4>";
$all_data = $cosmic->getAll();
foreach ($all_data as $item) {
    echo "ID: " . $item['id'] . " | Title: '" . $item['title'] . "' | Type: " . $item['type'] . "<br>";
}
?>