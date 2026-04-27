<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

// isset() verifica se o formulário foi enviado
if (isset($_POST['titulo'])) {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    
    $sql = "INSERT INTO tarefas (titulo, descricao) VALUES (:titulo, :descricao)";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':descricao', $descricao);
    $stmt->execute();
    
    header("Location: index.php");
    exit;
}
?>

<?php include 'layout.php'; ?>

    <h2>Nova Tarefa</h2>
    
    <form method="POST" action="">
        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control">
        </div>
        <div class="mb-3">
            <label>Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="index.php" class="btn btn-secondary">Voltar</a>
    </form>

<?php include 'footer.php'; ?>