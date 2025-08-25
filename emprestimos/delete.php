<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$id=$_GET['id'];
$pdo->prepare("DELETE FROM emprestimos WHERE id_emprestimo=?")->execute([$id]);
header("Location: read.php");
?>