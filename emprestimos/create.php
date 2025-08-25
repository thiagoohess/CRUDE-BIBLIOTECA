<link rel="stylesheet" href="../assets/style.css">
<?php
require_once("../config/db.php");

$livros = $pdo->query("SELECT * FROM livros")->fetchAll();
$leitores = $pdo->query("SELECT * FROM leitores")->fetchAll();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $data_emprestimo = $_POST['data_emprestimo'];
    $data_devolucao = $_POST['data_devolucao'] ?: null;

    if($data_devolucao && $data_devolucao < $data_emprestimo) die("Data de devolução não pode ser anterior à empréstimo.");

    $stmt = $pdo->prepare("INSERT INTO emprestimos (id_livro,id_leitor,data_emprestimo,data_devolucao) VALUES (?,?,?,?)");
    try{
        $stmt->execute([$_POST['id_livro'],$_POST['id_leitor'],$data_emprestimo,$data_devolucao]);
        echo "Empréstimo cadastrado! <a href='read.php'>Ver lista</a>";
    } catch(PDOException $e){
        die("Erro: ".$e->getMessage());
    }
}
?>
<form method="POST">
    Livro: 
    <select name="id_livro" required>
        <?php foreach($livros as $l) echo "<option value='{$l['id_livro']}'>{$l['titulo']}</option>"; ?>
    </select><br>
    Leitor: 
    <select name="id_leitor" required>
        <?php foreach($leitores as $l) echo "<option value='{$l['id_leitor']}'>{$l['nome']}</option>"; ?>
    </select><br>
    Data Empréstimo: <input type="date" name="data_emprestimo" required><br>
    Data Devolução: <input type="date" name="data_devolucao"><br>
    <button type="submit">Salvar</button>
</form>