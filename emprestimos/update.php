
<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$id=$_GET['id'];

$livros = $pdo->query("SELECT * FROM livros")->fetchAll();
$leitores = $pdo->query("SELECT * FROM leitores")->fetchAll();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $data_emprestimo = $_POST['data_emprestimo'];
    $data_devolucao = $_POST['data_devolucao'] ?: null;
    if($data_devolucao && $data_devolucao < $data_emprestimo) die("Data de devolução inválida.");

    $stmt=$pdo->prepare("UPDATE emprestimos SET id_livro=?, id_leitor=?, data_emprestimo=?, data_devolucao=? WHERE id_emprestimo=?");
    try{
        $stmt->execute([$_POST['id_livro'], $_POST['id_leitor'],$data_emprestimo,$data_devolucao,$id]);
        echo "Empréstimo atualizado! <a href='read.php'>Voltar</a>"; exit;
    }catch(PDOException $e){
        die("Erro: ".$e->getMessage());
    }
}

$stmt=$pdo->prepare("SELECT * FROM emprestimos WHERE id_emprestimo=?");
$stmt->execute([$id]);
$emp=$stmt->fetch();
?>
<form method="POST">
    Livro: 
    <select name="id_livro" required>
        <?php foreach($livros as $l) $sel=($l['id_livro']==$emp['id
