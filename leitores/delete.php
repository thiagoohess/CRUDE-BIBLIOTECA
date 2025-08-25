<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$id=$_GET['id'];
$pdo->prepare("DELETE FROM leitores WHERE id_leitor=?")->execute([$id]);
header("Location: read.php");
?>