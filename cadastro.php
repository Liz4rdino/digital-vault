<?php
require_once 'config.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha_pura = $_POST['senha'];

    $senha_hash = password_hash($senha_pura, PASSWORD_BCRYPT);

    $sql = "INSERT INTO usuarios (email, senha) VALUES (?, ?)";
    
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $email, $senha_hash);
        
        try {
            if (mysqli_stmt_execute($stmt)) {
                $mensagem = "<div class='alert alert-success'>Operador cadastrado com sucesso!.</div>";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $mensagem = "<div class='alert alert-danger'>Este e-mail já está registrado no sistema.</div>";
            } else {
                $mensagem = "<div class='alert alert-danger'>Erro crítico no banco de dados.</div>";
            }
        }
        
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cofre Digital - Cadastrar Credencial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <h2 class="text-center">Novo Operador</h2>
                <p class="text-muted text-center small">Registro Seguro</p>
                
                <?php echo $mensagem; ?>

                <form method="POST" class="border p-4 rounded bg-secondary shadow">
                    <div class="mb-3">
                        <label class="form-label">E-mail:</label>
                        <input type="email" name="email" class="form-control" placeholder="exemplo@cofre.local" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha:</label>
                        <input type="password" name="senha" class="form-control" placeholder="Digite uma senha forte" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mb-2">Salvar</button>
                    
                    <a href="login.php" class="btn btn-outline-light w-100">Voltar para o Login</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>