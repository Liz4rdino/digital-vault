<?php
session_start();
require_once 'config.php';

$ip_atual = $_SERVER['REMOTE_ADDR'];
$limite_tentativas = 3;
$tempo_bloqueio = 3; 
$erro = "";

$sql_check = "SELECT COUNT(*) as total FROM logs_tentativas WHERE ip = ? AND data_hora > DATE_SUB(NOW(), INTERVAL ? MINUTE)";
$stmt_check = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt_check, "si", $ip_atual, $tempo_bloqueio);
mysqli_stmt_execute($stmt_check);
$res_check = mysqli_stmt_get_result($stmt_check);
$tentativas = mysqli_fetch_assoc($res_check)['total'];
mysqli_stmt_close($stmt_check);

if ($tentativas >= $limite_tentativas) {
    die("Acesso bloqueado temporariamente por excesso de tentativas (Aguarde 3 min).");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_input = $_POST['email'];
    $pass_input = $_POST['senha'];

    $stmt = mysqli_prepare($conn, "SELECT id, email, senha, funcao, ativo FROM usuarios WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email_input);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if ($user['ativo'] == 0) {
            mysqli_stmt_close($stmt);
            die("Sua conta foi desativada pelo administrador.");
        }

        if (password_verify($pass_input, $user['senha'])) {
            mysqli_query($conn, "DELETE FROM logs_tentativas WHERE ip = '$ip_atual'");
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nome'] = explode('@', $user['email'])[0];
            $_SESSION['funcao'] = $user['funcao'];
            
            mysqli_stmt_close($stmt);
            header("Location: painel.php");
            exit;
        }
    }
    
    mysqli_stmt_close($stmt);
    
    $stmt_log = mysqli_prepare($conn, "INSERT INTO logs_tentativas (ip, usuario) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt_log, "ss", $ip_atual, $email_input);
    mysqli_stmt_execute($stmt_log);
    mysqli_stmt_close($stmt_log);
    
    $erro = "E-mail ou senha inválidos. Tentativa " . ($tentativas + 1) . " de $limite_tentativas.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cofre Digital - Autenticação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <h2 class="text-center mb-4">Cofre <span class="badge bg-success">SEGURO</span></h2>
                
                <?php if($erro) echo "<div class='alert alert-danger'>$erro</div>"; ?>

                <form method="POST" class="border p-4 rounded bg-secondary shadow">
                    <div class="mb-3">
                        <label class="form-label">E-mail:</label>
                        <input type="email" name="email" class="form-control" placeholder="operador@cofre.local" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha:</label>
                        <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Acessar</button>
                    <div class="mt-3 text-center">
                        <a href="cadastro.php" class="text-white-50 small">Novo Operador? Cadastre-se</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>