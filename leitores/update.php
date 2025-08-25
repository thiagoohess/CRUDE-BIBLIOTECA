<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$id=$_GET['id'];
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $stmt=$pdo->prepare("UPDATE leitores SET nome=?, email=?, telefone=? WHERE id_leitor=?");
    $stmt->execute([$_POST['nome'],$_POST['email'],$_POST['telefone'],$id]);
    echo "Leitor atualizado! <a href='read.php'>Voltar</a>"; exit;
}
$stmt=$pdo->prepare("SELECT * FROM leitores WHERE id_leitor=?");
$stmt->execute([$id]);
$leitor=$stmt->fetch();
?>
<form method="POST">
    Nome: <input type="text" name="nome" value="<?= $leitor['nome'] ?>" required><br>
    Email: <input type="email" name="email" value="<?= $leitor['email'] ?>"><br>
    Telefone: <input type="text" name="telefone" value="<?= $leitor['telefone'] ?>"><br>
    <button type="submit">Salvar</button>
</form>