<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");

$id = $_GET["id"];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE escritores SET nome=?, nacionalidade=?, ano_nascimento=? WHERE id_escritor=?");
    $stmt->execute([$_POST["nome"], $_POST["nacionalidade"], $_POST["ano_nascimento"], $id]);
    echo "Escritor atualizado! <a href='read.php'>Voltar</a>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM escritores WHERE id_escritor=?");
$stmt->execute([$id]);
$escritor = $stmt->fetch();
?>
<form method="POST">
    Nome: <input type="text" name="nome" value="<?= $escritor['nome'] ?>" required><br>
    Nacionalidade: <input type="text" name="nacionalidade" value="<?= $escritor['nacionalidade'] ?>"><br>
    Ano Nascimento: <input type="number" name="ano_nascimento" value="<?= $escritor['ano_nascimento'] ?>" required><br>
    <button type="submit">Salvar</button>
</form>