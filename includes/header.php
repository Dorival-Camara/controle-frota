<?php date_default_timezone_set("America/Sao_Paulo"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?>  Jaci Celeste</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="pagina_sistema">

<header class="topo">

    <div class="logo_sistema">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 7a5 5 0 1 0 5 5 4 4 0 0 1-5-5z"/>
        </svg>
        <span>Jaci Celeste</span>
    </div>

    <?php $pagina_atual = basename($_SERVER['PHP_SELF']); ?>

    <nav class="menu">
        <?php if ($_SESSION['perfil'] == "Administrador") { ?>
            <a href="dashboard.php" <?php if ($pagina_atual == "dashboard.php") { echo 'class="link_ativo"'; } ?>>Início</a>
            <a href="categorias.php" <?php if ($pagina_atual == "categorias.php" || $pagina_atual == "categoria_form.php") { echo 'class="link_ativo"'; } ?>>Categorias</a>
            <a href="aeroportos.php" <?php if ($pagina_atual == "aeroportos.php" || $pagina_atual == "aeroporto_form.php") { echo 'class="link_ativo"'; } ?>>Aeroportos</a>
            <a href="avioes.php" <?php if ($pagina_atual == "avioes.php" || $pagina_atual == "aviao_form.php") { echo 'class="link_ativo"'; } ?>>Aviões</a>
            <a href="manutencoes.php" <?php if ($pagina_atual == "manutencoes.php" || $pagina_atual == "manutencao_form.php") { echo 'class="link_ativo"'; } ?>>Manutenções</a>
            <a href="voos.php" <?php if ($pagina_atual == "voos.php" || $pagina_atual == "voo_form.php") { echo 'class="link_ativo"'; } ?>>Voos</a>
        <?php } else { ?>
            <a href="voos.php" <?php if ($pagina_atual == "voos.php" || $pagina_atual == "comprar.php") { echo 'class="link_ativo"'; } ?>>Voos</a>
            <a href="minhas_passagens.php" <?php if ($pagina_atual == "minhas_passagens.php") { echo 'class="link_ativo"'; } ?>>Minhas passagens</a>
        <?php } ?>
    </nav>

    <div class="usuario_topo">
        <span>Olá, <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?></span>
        <a href="../../controller/logout.php">Sair</a>
    </div>

</header>

<main class="conteudo">