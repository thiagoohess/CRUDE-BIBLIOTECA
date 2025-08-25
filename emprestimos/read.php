<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");
$stmt=$pdo->query("
    SELECT emp.*, l.titulo, le.nome as leitor 
    FROM emprestimos emp 
    JOIN livros l ON emp.id_livro = l.id_livro
    JOIN leitores le ON emp.id_leitor = le.id_leitor
");
echo "<a href='create.php'>Novo Empréstimo</a><br><br>";
echo "<table border='1'><tr><th>ID</th><th>Livro</th><th>Leitor</th><th>Data Empréstimo</th><th>Data Devolução</th><th>Ações</th></tr>";
while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
    echo "<tr>
        <td>{$row['id_emprestimo']}</td>
        <td>{$row['titulo']}</td>
        <td>{$row['leitor']}</td>
        <td>{$row['data_emprestimo']}</td>
        <td>{$row['data_devolucao']}</td>
        <td>
            <a href='update.php?id={$row['id_emprestimo']}'>Editar</a> | 
            <a href='delete.php?id={$row['id_emprestimo']}'>Excluir</a>
        </td>
    </tr>";
}
echo "</table>";
?>