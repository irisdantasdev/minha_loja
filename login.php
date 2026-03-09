<?php
require_once 'includes/config.php';
session_start();
$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE Email = ?");
    $stmt->execute([$_POST['email']]);
    $u = $stmt->fetch();

    if ($u && password_verify($_POST['senha'], $u['Senha'])) {
        $_SESSION['usuario_id'] = $u['Id'];
        $_SESSION['usuario_nome'] = $u['Nome'];
        $_SESSION['usuario_email'] = $u['Email'];
        header("Location: dashboard.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - Food Automation</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="page-auth">
    <div class="login-wrapper">
        <div class="login-box">
            <div class="login-header">
                <img src="assets/img/logo.png" alt="Food Automation" class="login-logo">
            </div>

            <?php if ($erro): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?= $erro ?>
            </div>
            <?php endif; ?>

            <?php if (isset($_GET['sucesso'])): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> Cadastro realizado com sucesso!
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email"><i class="fa-solid fa-envelope"></i> E-mail</label>
                    <input type="email" id="email" name="email" required placeholder="seu@email.com">
                </div>
                <div class="form-group">
                    <label for="senha"><i class="fa-solid fa-lock"></i> Senha</label>
                    <input type="password" id="senha" name="senha" required placeholder="••••••••">
                </div>
                <button type="submit">
                    <i class="fa-solid fa-right-to-bracket"></i> Entrar
                </button>
            </form>

            <div class="link-action">
                <a href="cadastro.php">Não tem conta? <strong>Cadastre-se</strong></a>
            </div>
        </div>
    </div>
</body>

</html>