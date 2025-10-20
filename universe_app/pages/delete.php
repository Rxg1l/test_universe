<?php
include '../config.php';
include '../classes/Database.php';
include '../classes/CosmicObject.php';

$db = new Database();
$cosmic = new CosmicObject($db);

$id = $_GET['id'];
$cosmic->delete($id);
header("Location: ../index.php");