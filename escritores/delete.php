<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$id = $_GET["id"];
$pdo->prepare("DELETE FROM escritores WHERE id_escritor=?")->execute([$id]);
header("Location: read.php");
?>