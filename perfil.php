<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'includes/config.php';

$sucesso = "";
$erro = "";

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha_atual = $_POST['senha_atual'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    try {
        // Atualizar nome e email
        if (empty($nome) || empty($email)) {
            $erro = "Nome e e-mail são obrigatórios.";
        } else {
            $check = $pdo->prepare("SELECT id FROM usuarios WHERE Email = ? AND id != ?");
            $check->execute([$email, $_SESSION['usuario_id']]);
            if ($check->fetch()) {
                $erro = "Este e-mail já está em uso por outra conta.";
            } else {
                if (!empty($nova_senha)) {
                    if (empty($senha_atual)) {
                        $erro = "Informe a senha atual para alterar a senha.";
                    } elseif (!password_verify($senha_atual, $usuario['Senha'])) {
                        $erro = "Senha atual incorreta.";
                    } elseif ($nova_senha !== $confirma_senha) {
                        $erro = "A nova senha e a confirmação não coincidem.";
                    } elseif (strlen($nova_senha) < 6) {
                        $erro = "A nova senha deve ter pelo menos 6 caracteres.";
                    } else {
                        $hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE usuarios SET Nome = ?, Email = ?, Senha = ? WHERE id = ?");
                        $stmt->execute([$nome, $email, $hash, $_SESSION['usuario_id']]);
                        $sucesso = "Perfil e senha atualizados com sucesso!";
                    }
                } else {
                    $stmt = $pdo->prepare("UPDATE usuarios SET Nome = ?, Email = ? WHERE id = ?");
                    $stmt->execute([$nome, $email, $_SESSION['usuario_id']]);
                    $sucesso = "Perfil atualizado com sucesso!";
                }

                if ($sucesso) {
                    $_SESSION['usuario_nome'] = $nome;
                    $_SESSION['usuario_email'] = $email;

                    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
                    $stmt->execute([$_SESSION['usuario_id']]);
                    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                }
            }
        }
    } catch (Exception $e) {
        $erro = "Erro ao atualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Meu Perfil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <header class="menu-superior">
        <div class="menu-logo">
            <img src="assets/img/logo.png" alt="Food Automation">
            <span>Food Automation</span>
        </div>
        <nav>
            <span class="menu-greeting">
                <i class="fa-regular fa-circle-user"></i> Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>
            </span>
            <a href="index.php">
                <i class="fa-solid fa-house"></i> Início
            </a>
            <a href="perfil.php" class="nav-active">
                <i class="fa-solid fa-user-gear"></i> Perfil
            </a>
            <a href="#" id="btn-sair" class="sair">
                <i class="fa-solid fa-right-from-bracket"></i> Sair
            </a>
        </nav>
    </header>

    <div class="perfil-container">
        <div class="perfil-card">
            <div class="perfil-header">
                <div class="perfil-avatar">
                    <i class="fa-solid fa-circle-user"></i>
                </div>
                <h2>Meu Perfil</h2>
                <p class="perfil-subtitle">Gerencie suas informações pessoais</p>
            </div>

            <?php if ($sucesso): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> <?= $sucesso ?>
            </div>
            <?php endif; ?>

            <?php if ($erro): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?= $erro ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <!-- Dados pessoais -->
                <div class="perfil-section">
                    <h3><i class="fa-solid fa-user"></i> Dados Pessoais</h3>

                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($usuario['Nome']) ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['Email']) ?>"
                            required>
                    </div>
                </div>

                <!-- Alterar senha -->
                <div class="perfil-section">
                    <h3><i class="fa-solid fa-lock"></i> Alterar Senha</h3>

                    <div class="form-group">
                        <label for="senha_atual">Senha Atual</label>
                        <input type="password" id="senha_atual" name="senha_atual" placeholder="Digite sua senha atual">
                    </div>

                    <div class="form-group">
                        <label for="nova_senha">Nova Senha</label>
                        <input type="password" id="nova_senha" name="nova_senha" placeholder="Mínimo 6 caracteres">
                    </div>

                    <div class="form-group">
                        <label for="confirma_senha">Confirmar Nova Senha</label>
                        <input type="password" id="confirma_senha" name="confirma_senha"
                            placeholder="Repita a nova senha">
                    </div>
                </div>

                <div class="perfil-actions">
                    <button type="submit" class="btn-salvar">
                        <i class="fa-solid fa-floppy-disk"></i> Salvar Alterações
                    </button>
                    <a href="index.php" class="btn-voltar">
                        <i class="fa-solid fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div id="logout-overlay" class="logout-overlay hidden"></div>
    <div id="logout-card" class="logout-card hidden">
        <h2>Tem certeza que deseja sair?</h2>
        <div class="logout-buttons">
            <a href="logout.php" class="btn-confirm">Sair</a>
            <button type="button" id="btn-cancelar" class="btn-cancel">Cancelar</button>
        </div>
    </div>

    <script src="assets/js/script.js"></script>

</body>

</html>