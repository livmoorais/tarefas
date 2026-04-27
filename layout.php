<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Tarefas</title>
    <!-- Bootstrap 5 - Framework escolhido -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Minhas Tarefas</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-light">
                    Bem-vindo, <strong><?php echo $_SESSION["usuario"]; ?></strong>
                </span>
                <a class="nav-link text-white" href="logout.php">Sair</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">