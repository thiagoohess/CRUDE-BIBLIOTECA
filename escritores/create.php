<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO escritores (nome, nacionalidade, ano_nascimento) VALUES (?, ?, ?)");
    $stmt->execute([$_POST["nome"], $_POST["nacionalidade"], $_POST["ano_nascimento"]]);
    echo "Escritor cadastrado com sucesso! <a href='read.php'>Ver lista</a>";
}
?>
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Nacionalidade: <input type="text" name="nacionalidade"><br>
    Ano Nascimento: <input type="number" name="ano_nascimento" required><br>
    <button type="submit">Salvar</button>
</form>