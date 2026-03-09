<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'includes/config.php';

$stmt = $pdo->query('SELECT * FROM produtos ORDER BY Nome');
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$email = $_SESSION['usuario_email'];
$email_mascarado = substr($email, 0, 2) . "*****" . strstr($email, "@");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Font Awesome CDN -->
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
                Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>
            </span>
            <a href="perfil.php">
                <i class="fa-solid fa-user-gear"></i> Perfil
            </a>
            <a href="#" id="btn-sair" class="sair">
                <i class="fa-solid fa-right-from-bracket"></i> Sair
            </a>
        </nav>
    </header>

    <div class="produtos-lista">
        <h1>Produtos disponíveis</h1>
        <div class="dashboard-wrapper">
            <?php if (empty($produtos)): ?>
            <p>Nenhum produto cadastrado.</p>
            <?php else: ?>
            <?php foreach ($produtos as $p): ?>
            <div class="produto-item">
                <img src="assets/img/brigadeiro.png" alt=""><br>
                <strong><?= htmlspecialchars($p['Nome']) ?></strong>
                – R$ <?= number_format($p['Valor'], 2, ',', '.') ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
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