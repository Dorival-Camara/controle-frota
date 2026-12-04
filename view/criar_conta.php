<?php

session_start();

$erro = "";
if (isset($_SESSION['erro_cadastro'])) {
    $erro = $_SESSION['erro_cadastro'];
    unset($_SESSION['erro_cadastro']);
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | Jaci Celeste</title>
    <link rel="icon" href="../assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="pagina_entrar">

    <div class="ceu_entrar" aria-hidden="true">
        <div class="foto_entrar"></div>
        <div class="reflexo_entrar"></div>
    </div>

    <div class="logo_entrar">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 7a5 5 0 1 0 5 5 4 4 0 0 1-5-5z"/>
        </svg>
        <span>Jaci Celeste</span>
    </div>

    <h1 class="titulo_entrar">Sua próxima história começa a bordo.</h1>
    <h3 class="subtitulo_entrar">Viaje pelo Brasil com mais conforto, leveza e liberdade para escolher o seu destino.</h3>

    <div class="fundo_login">

        <div class="caixa_login">

            <h1 class="titulo_login">Crie sua conta</h1>
            <h3 class="subtitulo_login">Cadastre-se e escolha o seu próximo destino.</h3>

            <?php if ($erro != "") { ?>
                <div class="aviso_erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php } ?>

            <form action="../controller/criar_conta.php" method="POST">

                <div class="grupo_campo">
                    <label for="nome">Nome</label>
                    <input type="text" name="nome" id="nome" class="campo" placeholder="Seu nome completo" autocomplete="name" required>
                </div>

                <div class="grupo_campo">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" class="campo" placeholder="voce@gmail.com" autocomplete="email" required>
                </div>

                <div class="grupo_campo">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" id="senha" class="campo" placeholder="Crie uma senha" autocomplete="new-password" required>
                </div>

                <div class="grupo_campo">
                    <label for="confirmar_senha">Confirmar senha</label>
                    <input type="password" name="confirmar_senha" id="confirmar_senha" class="campo" placeholder="Repita a senha" autocomplete="new-password" required>
                </div>

                <button type="submit" class="botao_entrar">Criar conta</button>

                <h3 class="titulo_criar">Já tem conta?</h3>

                <div class="criar_conta"><a href="index.php">Entrar</a></div>

            </form>

        </div>

    </div>

</body>
</html>
