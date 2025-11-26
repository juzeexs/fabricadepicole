

<?php
include('conexao.php');

if(isset($_POST['username']) || isset($_POST['password'])) {

    if(strlen($_POST['username']) == 0) {
        $erro = "Preencha o seu usuário";
    } else if(strlen($_POST['password']) == 0) {
        $erro = "Preencha sua senha";
    } else {

        $usuario = $conn->real_escape_string($_POST['username']);
        $senha = $conn->real_escape_string($_POST['password']);

        // Verifica no banco de dados
        $sql_code = "SELECT * FROM usuarios WHERE username = '$usuario' AND password = '$senha'";
        $sql_query = $conn->query($sql_code) or die("Falha na execução do código SQL: " . $conn->error);

        $quantidade = $sql_query->num_rows;

        if($quantidade == 1) {
            
            $usuario_logado = $sql_query->fetch_assoc();

            if(!isset($_SESSION)) {
                session_start();
            }

            $_SESSION['id'] = $usuario_logado['id'];
            $_SESSION['nome'] = $usuario_logado['username'];

            header("Location: index.php"); // Redireciona para o Dashboard
            exit;

        } else {
            $erro = "Falha ao logar! E-mail ou senha incorretos";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fábrica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <h2 style="margin-bottom: 20px; color: var(--primary-dark);">🔐 Acesso Restrito</h2>
            
            <?php if(isset($erro)): ?>
                <div class="alert" style="background: #f8d7da; color: #721c24; margin-bottom: 15px;">
                    <?php echo $erro; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group" style="text-align: left;">
                    <label>Usuário:</label>
                    <input type="text" name="username" required placeholder="admin">
                </div>
                
                <div class="input-group" style="text-align: left;">
                    <label>Senha:</label>
                    <input type="password" name="password" required placeholder="****">
                </div>
                
                <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 10px;">Entrar no Sistema</button>
            </form>
        </div>
    </div>
</body>
</html>