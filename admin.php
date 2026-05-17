<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['funcao']) || $_SESSION['funcao'] !== 'admin') {
    http_response_code(403);
    die("Acesso Negado: Esta área requer privilégios de Administrador.");
}

if (isset($_GET['toggle_id'])) {
    $id_alvo = intval($_GET['toggle_id']); 
    
    if ($id_alvo === $_SESSION['user_id']) {
        echo "<script>alert('Erro de Segurança: Não pode desativar a sua própria conta master!'); window.location.href='admin.php';</script>";
        exit;
    }

    $sql_toggle = "UPDATE usuarios SET ativo = NOT ativo WHERE id = ?";
    if ($stmt_toggle = mysqli_prepare($conn, $sql_toggle)) {
        mysqli_stmt_bind_param($stmt_toggle, "i", $id_alvo);
        mysqli_stmt_execute($stmt_toggle);
        mysqli_stmt_close($stmt_toggle);
    }
    
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Centro de Controle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

    <nav class="navbar navbar-dark bg-danger shadow mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">🛡️ <strong>Cofre Digital</strong> | Admin Panel</a>
            <div class="d-flex">
                <span class="navbar-text me-3 text-white">
                    Operador Master: <strong class="text-warning"><?= htmlspecialchars($_SESSION['nome']); ?></strong>
                </span>
                <a href="painel.php" class="btn btn-outline-light btn-sm me-2">Ver Meu Painel</a>
                <a href="logout.php" class="btn btn-dark btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card bg-secondary text-white shadow-sm h-100">
                    <div class="card-header bg-black text-warning">
                        <h5 class="mb-0">Gerenciamento de Usuários</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-dark table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>E-mail</th>
                                    <th>Nível</th>
                                    <th>Status</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res_users = mysqli_query($conn, "SELECT id, email, funcao, ativo FROM usuarios");
                                while ($u = mysqli_fetch_assoc($res_users)):
                                ?>
                                <tr>
                                    <td class="small"><?= htmlspecialchars($u['email']); ?></td>
                                    <td>
                                        <span class="badge <?= $u['funcao'] === 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                            <?= htmlspecialchars($u['funcao']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $u['ativo'] ? '<span class="text-success">● Ativo</span>' : '<span class="text-danger">○ Suspenso</span>'; ?>
                                    </td>
                                    <td>
                                        <a href="?toggle_id=<?= $u['id']; ?>" class="btn btn-sm <?= $u['ativo'] ? 'btn-outline-danger' : 'btn-success'; ?>">
                                            <?= $u['ativo'] ? 'Desativar' : 'Ativar'; ?>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card bg-secondary text-white shadow-sm h-100">
                    <div class="card-header bg-black text-danger">
                        <h5 class="mb-0">Logs de Auditoria</h5>
                    </div>
                    <div class="card-body">
                        
                        <div class="accordion accordion-flush" id="accordionLogs">
                            <?php
                            $res_datas = mysqli_query($conn, "SELECT DISTINCT DATE(data_hora) as data_dia FROM logs_tentativas ORDER BY data_dia DESC");
                            
                            if (mysqli_num_rows($res_datas) == 0) {
                                echo "<p class='text-muted text-center p-3'>Nenhum incidente registrado até o momento.</p>";
                            }

                            $contador = 0;
                            while ($dia = mysqli_fetch_assoc($res_datas)):
                                $data_atual = $dia['data_dia'];
                                $data_formatada = date("d/m/Y", strtotime($data_atual));
                                $id_pasta = "pasta_" . $contador;
                            ?>
                                <div class="accordion-item bg-dark text-white border-secondary">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-black text-warning font-monospace" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $id_pasta; ?>">
                                            📂 LOG_DAY_<?= $data_atual; ?>.log (<?= $data_formatada; ?>)
                                        </button>
                                    </h2>
                                    <div id="<?= $id_pasta; ?>" class="accordion-collapse collapse" data-bs-parent="#accordionLogs">
                                        <div class="accordion-body p-2">
                                            <table class="table table-dark table-hover table-sm small mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>IP Origem</th>
                                                        <th>Usuário Alvo</th>
                                                        <th>Hora</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $stmt_diario = mysqli_prepare($conn, "SELECT ip, usuario, TIME(data_hora) as hora FROM logs_tentativas WHERE DATE(data_hora) = ? ORDER BY data_hora DESC");
                                                    mysqli_stmt_bind_param($stmt_diario, "s", $data_atual);
                                                    mysqli_stmt_execute($stmt_diario);
                                                    $res_diario = mysqli_stmt_get_result($stmt_diario);
                                                    
                                                    while ($l = mysqli_fetch_assoc($res_diario)):
                                                    ?>
                                                        <tr>
                                                            <td class="font-monospace text-info"><?= htmlspecialchars($l['ip']); ?></td>
                                                            <td><?= htmlspecialchars($l['usuario']); ?></td>
                                                            <td class="text-white-50"><?= $l['hora']; ?></td>
                                                        </tr>
                                                    <?php 
                                                    endwhile; 
                                                    mysqli_stmt_close($stmt_diario);
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                $contador++;
                            endwhile; 
                            ?>
                        </div> </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>