<?php
include 'header.php';
include 'config.php';
include 'classes/Database.php';
include 'classes/CosmicObject.php';

$db = new Database();
$cosmic = new CosmicObject($db);
$data = $cosmic->getAll();
?>

<div class="container">
    <h1>🌠 Jelajahi Alam Semesta</h1>
    <a href="explore.php">Eksplorasi</a>

    <div class="card-grid">
        <?php foreach ($data as $row): ?>
        <div class="card">
            <img src="assets/images/<?= $row['id']; ?>.jpg" alt="<?= $row['title']; ?>">
            <h3><?= $row['title']; ?></h3>
            <p><?= $row['description']; ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>