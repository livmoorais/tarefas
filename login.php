<?php
session_start();
include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                        
                        <?php
                            // isset() verifica se o formulário foi enviado
                            if (isset($_POST['usuario']) && isset($_POST['senha'])) {
                                
                                $usuario = $_POST['usuario'];
                                $senha = md5($_POST['senha']);
                                
                                $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND senha = :senha";
                                $stmt = $conexao->prepare($sql);
                                $stmt->bindParam(':usuario', $usuario);
                                $stmt->bindParam(':senha', $senha);
                                $stmt->execute();
                                
                                $user = $stmt->fetch(PDO::FETCH_OBJ);
                                
                                if ($user) {
                                    $_SESSION["usuario_id"] = $user->id;
                                    $_SESSION["usuario"] = $user->usuario;
                                    header("Location: index.php");
                                    exit;
                                } else {
                                    echo '<div class="alert alert-danger">Usuário ou senha incorretos!</div>';
                                }
                            }
                        ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label>Usuário</label>
                                <input type="text" name="usuario" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Senha</label>
                                <input type="password" name="senha" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>