<?php
session_start();
include 'conexao.php';

// Verifica sessão
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

// Busca as tarefas - igual você fazia no logar.php
$sql = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
$consulta = $conexao->query($sql);
?>

<?php include 'layout.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Minhas Tarefas</h2>
        <a href="nova.php" class="btn btn-success">+ Nova Tarefa</a>
    </div>

    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Título</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
                // Mesma lógica do logar.php que você já conhece
                while ($linha = $consulta->fetch(PDO::FETCH_OBJ)) {
            ?>
            <tr>
                <td>
                    <?php echo $linha->titulo; ?>
                    <?php if ($linha->descricao != ""): ?>
                        <br><small><?php echo $linha->descricao; ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <?php
                        // Usando if/else que você aprendeu
                        if ($linha->status == 'concluida') {
                            echo '<span class="badge bg-success">Concluida</span>';
                        } else {
                            echo '<span class="badge bg-warning text-dark">Pendente</span>';
                        }
                    ?>
                </td>
                <td>
                    <a href="editar.php?id=<?php echo $linha->id; ?>" class="btn btn-sm btn-primary">Editar</a>
                    
                    <?php if ($linha->status == 'pendente'): ?>
                        <a href="concluir.php?id=<?php echo $linha->id; ?>" class="btn btn-sm btn-success">Concluir</a>
                    <?php endif; ?>
                    
                    <a href="excluir.php?id=<?php echo $linha->id; ?>" class="btn btn-sm btn-danger" 
                       onclick="return confirm('Tem certeza?')">Excluir</a>
                </td>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>

<?php include 'footer.php'; ?>