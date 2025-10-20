<?php
// Function to read and decode the JSON data
function getCosmicData() {
    $jsonData = file_get_contents('../data.json');
    return json_decode($jsonData, true);
}

// Get the data
$cosmicData = getCosmicData();
?>