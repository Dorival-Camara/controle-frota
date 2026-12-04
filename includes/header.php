<?php date_default_timezone_set("America/Sao_Paulo"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?> | Jaci Celeste</title>
    <link rel="icon" href="../../assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="pagina_sistema">

<input type="checkbox" id="abrir_menu" class="controle_menu">

<aside class="barra_lateral">

    <div class="logo_sistema">
        <span class="selo_logo">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 7a5 5 0 1 0 5 5 4 4 0 0 1-5-5z"/>
            </svg>
        </span>
        <span class="nome_logo">
            Jaci Celeste
            <small>Controle de frota</small>
        </span>
    </div>

    <?php $pagina_atual = basename($_SERVER['PHP_SELF']); ?>

    <nav class="menu">
        <?php if ($_SESSION['perfil'] == "Administrador") { ?>
            <span class="rotulo_menu">Gestão</span>
            <a href="dashboard.php" <?php if ($pagina_atual == "dashboard.php") { echo 'class="link_ativo"'; } ?>>Início</a>
            <a href="categorias.php" <?php if ($pagina_atual == "categorias.php" || $pagina_atual == "categoria_form.php") { echo 'class="link_ativo"'; } ?>>Categorias</a>
            <a href="aeroportos.php" <?php if ($pagina_atual == "aeroportos.php" || $pagina_atual == "aeroporto_form.php") { echo 'class="link_ativo"'; } ?>>Aeroportos</a>
            <a href="avioes.php" <?php if ($pagina_atual == "avioes.php" || $pagina_atual == "aviao_form.php") { echo 'class="link_ativo"'; } ?>>Aviões</a>
            <a href="manutencoes.php" <?php if ($pagina_atual == "manutencoes.php" || $pagina_atual == "manutencao_form.php") { echo 'class="link_ativo"'; } ?>>Manutenções</a>
            <a href="voos.php" <?php if ($pagina_atual == "voos.php" || $pagina_atual == "voo_form.php") { echo 'class="link_ativo"'; } ?>>Voos</a>
        <?php } else { ?>
            <span class="rotulo_menu">Minha viagem</span>
            <a href="voos.php" <?php if ($pagina_atual == "voos.php" || $pagina_atual == "comprar.php") { echo 'class="link_ativo"'; } ?>>Voos</a>
            <a href="minhas_passagens.php" <?php if ($pagina_atual == "minhas_passagens.php") { echo 'class="link_ativo"'; } ?>>Minhas passagens</a>
        <?php } ?>
    </nav>

    <div class="usuario_menu">
        <span class="foto_usuario"></span>
        <span class="dados_usuario">
            <strong><?php echo htmlspecialchars($_SESSION['nome_usuario']); ?></strong>
            <small><?php echo htmlspecialchars($_SESSION['perfil']); ?></small>
        </span>
        <a href="../../controller/logout.php" class="botao_sair" title="Sair">Sair</a>
    </div>

</aside>

<label for="abrir_menu" class="fundo_menu" aria-hidden="true"></label>

<div class="area_principal">

<header class="topo">
    <label for="abrir_menu" class="botao_menu" title="Abrir menu"></label>
    <span class="caminho_pagina">
        <?php if ($_SESSION['perfil'] == "Administrador") { ?>Gestão<?php } else { ?>Minha viagem<?php } ?>
        <span class="separador_caminho">/</span>
        <strong><?php echo $titulo_pagina; ?></strong>
    </span>
    <span class="data_topo"><?php echo date("d/m/Y"); ?></span>
</header>

<main class="conteudo">
