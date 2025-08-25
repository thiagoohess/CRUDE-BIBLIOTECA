<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$stmt = $pdo->query("SELECT * FROM escritores");
echo "<a href='create.php'>Novo Escritor</a><br><br>";
echo "<table border='1'><tr><th>ID</th><th>Nome</th><th>Nacionalidade</th><th>Ano</th><th>Ações</th></tr>";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$row['id_escritor']}</td>
        <td>{$row['nome']}</td>
        <td>{$row['nacionalidade']}</td>
        <td>{$row['ano_nascimento']}</td>
        <td>
            <a href='update.php?id={$row['id_escritor']}'>Editar</a> | 
            <a href='delete.php?id={$row['id_escritor']}'>Excluir</a>
        </td>
    </tr>";
}
echo "</table>";
?>