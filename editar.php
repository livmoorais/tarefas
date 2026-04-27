<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// isset() verifica se o formulário foi enviado
if (isset($_POST['titulo'])) {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];
    
    $sql = "UPDATE tarefas SET titulo=:titulo, descricao=:descricao, status=:status WHERE id=:id";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':descricao', $descricao);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM tarefas WHERE id = :id";
$stmt = $conexao->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$tarefa = $stmt->fetch(PDO::FETCH_OBJ);
?>

<?php include 'layout.php'; ?>

    <h2>Editar Tarefa</h2>
    
    <form method="POST" action="">
        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control" value="<?php echo $tarefa->titulo; ?>">
        </div>
        <div class="mb-3">
            <label>Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"><?php echo $tarefa->descricao; ?></textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="pendente" <?php if ($tarefa->status == 'pendente') echo 'selected'; ?>>Pendente</option>
                <option value="concluida" <?php if ($tarefa->status == 'concluida') echo 'selected'; ?>>Concluída</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="index.php" class="btn btn-secondary">Voltar</a>
    </form>

<?php include 'footer.php'; ?>