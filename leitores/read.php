<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$stmt=$pdo->query("SELECT * FROM leitores");
echo "<a href='create.php'>Novo Leitor</a><br><br>";
echo "<table border='1'><tr><th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Ações</th></tr>";
while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
    echo "<tr>
        <td>{$row['id_leitor']}</td>
        <td>{$row['nome']}</td>
        <td>{$row['email']}</td>
        <td>{$row['telefone']}</td>
        <td>
            <a href='update.php?id={$row['id_leitor']}'>Editar</a> | 
            <a href='delete.php?id={$row['id_leitor']}'>Excluir</a>
        </td>
    </tr>";
}
echo "</table>";
?>