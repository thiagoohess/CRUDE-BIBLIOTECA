<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $stmt = $pdo->prepare("INSERT INTO leitores (nome,email,telefone) VALUES (?,?,?)");
    $stmt->execute([$_POST['nome'],$_POST['email'],$_POST['telefone']]);
    echo "Leitor cadastrado! <a href='read.php'>Ver lista</a>";
}
?>
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email"><br>
    Telefone: <input type="text" name="telefone"><br>
    <button type="submit">Salvar</button>
</form>