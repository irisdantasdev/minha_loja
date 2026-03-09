<?php
require_once 'includes/config.php';
$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $conf  = $_POST['confirma_senha'];

    try {
        if ($senha !== $conf) {
            $erro = "As senhas não coincidem.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (Nome, Email, Senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $hash]);
            header("Location: login.php?sucesso=1");
            exit;
        }
    } catch (Exception $e) {
        $erro = "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro - Food Automation</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="page-auth">
    <div class="login-wrapper">
        <div class="login-box">
            <div class="login-header">
                <img src="assets/img/logo.png" alt="Food Automation" class="login-logo">
                <h2>Criar Conta</h2>
                <p>Preencha os dados para se cadastrar</p>
            </div>

            <?php if ($erro): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?= $erro ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nome"><i class="fa-solid fa-user"></i> Nome</label>
                    <input type="text" id="nome" name="nome" required placeholder="Seu nome completo">
                </div>
                <div class="form-group">
                    <label for="email"><i class="fa-solid fa-envelope"></i> E-mail</label>
                    <input type="email" id="email" name="email" required placeholder="seu@email.com">
                </div>
                <div class="form-group">
                    <label for="senha"><i class="fa-solid fa-lock"></i> Senha</label>
                    <input type="password" id="senha" name="senha" required placeholder="Mínimo 6 caracteres">
                </div>
                <div class="form-group">
                    <label for="confirma_senha"><i class="fa-solid fa-lock"></i> Confirmar Senha</label>
                    <input type="password" id="confirma_senha" name="confirma_senha" required
                        placeholder="Repita a senha">
                </div>
                <button type="submit">
                    <i class="fa-solid fa-user-plus"></i> Cadastrar
                </button>
            </form>

            <div class="link-action">
                <a href="login.php"><i class="fa-solid fa-arrow-left"></i> Voltar ao Login</a>
            </div>
        </div>
    </div>
</body>

</html>