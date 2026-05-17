<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Cofre Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container">
            <span class="navbar-brand">Cofre Digital v1.0</span>
            <div class="d-flex">
                <span class="me-3 mt-1">Bem-vindo, <strong><?= htmlspecialchars($_SESSION['nome']); ?></strong></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Encerrar Sessão</a>
            </div>
        </div>
    </nav>

    <div class="mt-4">
    <p>Painel de Controle do Operador</p>
    
    <?php if (isset($_SESSION['funcao']) && $_SESSION['funcao'] === 'admin'): ?>
        <a href="admin.php" class="btn btn-danger me-2">🛡️ Painel Admin</a>
    <?php endif; ?>
</div>

    <div class="container">
        <div class="card bg-secondary text-white border-info">
            <div class="card-header border-info">
                <h5>Status do Sistema</h5>
            </div>
            <div class="card-body text-center p-5">
                <h1 class="display-4">🔓</h1>
                <h3>ACESSO CONCEDIDO</h3>
                <p class="lead">Área de Administração.</p>
                <hr>
                <p class="small text-warning">Atenção: Suas ações estão sendo monitoradas.</p>
            </div>
        </div>
    </div>

</body>
</html>
