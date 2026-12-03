<?php

$perfil_pagina = "Cliente";
$titulo_pagina = "Cartão de embarque";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

if (!isset($_GET['passagem'])) {
    header("Location: minhas_passagens.php");
    exit;
}

$id_passagem = intval($_GET['passagem']);
$id_usuario = $_SESSION['id_usuario'];

$sql = "SELECT passagem.id_passagem, passagem.assento, passagem.status_compra,
               voo.id_voo, voo.codigo_voo, voo.data_partida, voo.data_chegada,
               origem.codigo_iata AS codigo_origem, origem.cidade AS cidade_origem,
               destino.codigo_iata AS codigo_destino, destino.cidade AS cidade_destino,
               avioes.nome_avioes, usuario.nome_usuario
        FROM passagem
        INNER JOIN voo ON passagem.id_voo = voo.id_voo
        INNER JOIN aeroporto AS origem ON voo.id_origem = origem.id_aeroporto
        INNER JOIN aeroporto AS destino ON voo.id_destino = destino.id_aeroporto
        INNER JOIN avioes ON voo.id_avioes = avioes.id_avioes
        INNER JOIN usuario ON passagem.id_usuario = usuario.id_usuario
        WHERE passagem.id_passagem = $id_passagem
        AND passagem.id_usuario = $id_usuario";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: minhas_passagens.php");
    exit;
}

$passagem = mysqli_fetch_assoc($resultado);

$mensagem = "";
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}

$nome = trim($passagem['nome_usuario']);
$portao = str_pad(($passagem['id_voo'] % 20) + 1, 2, "0", STR_PAD_LEFT);
$hora_embarque = date("H:i", strtotime($passagem['data_partida']) - 40 * 60);
$localizador = "JC" . str_pad($passagem['id_passagem'], 6, "0", STR_PAD_LEFT);

$assento = "--";
if ($passagem['assento'] != "") {
    $assento = $passagem['assento'];
}

$classe_cartao = "cartao_embarque";
$saudacao = "Boa viagem, " . $nome . "!";
if ($passagem['status_compra'] == "Cancelada") {
    $classe_cartao = "cartao_embarque cartao_cancelado";
    $saudacao = "Passagem cancelada";
}

include("../../includes/header.php");

?>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo htmlspecialchars($mensagem); ?></div>
<?php } ?>

<h1 class="saudacao_embarque"><?php echo htmlspecialchars($saudacao); ?></h1>

<div class="<?php echo $classe_cartao; ?>">

    <div class="janela_cartao"></div>

    <div class="corpo_cartao">

        <div class="topo_cartao">
            <div class="logo_cartao">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 7a5 5 0 1 0 5 5 4 4 0 0 1-5-5z"/>
                </svg>
                <span>Jaci Celeste</span>
            </div>
            <span class="tipo_cartao">Cartão de embarque</span>
            <span class="pilula" data-situacao="<?php echo htmlspecialchars($passagem['status_compra']); ?>"><?php echo htmlspecialchars($passagem['status_compra']); ?></span>
        </div>

        <div class="rota_cartao">
            <div class="cidade_cartao">
                <span class="sigla_cartao"><?php echo htmlspecialchars($passagem['codigo_origem']); ?></span>
                <span class="nome_cidade_cartao"><?php echo htmlspecialchars($passagem['cidade_origem']); ?></span>
            </div>
            <div class="trajeto_cartao">
                <span class="aviao_trajeto">✈&#xFE0E;</span>
            </div>
            <div class="cidade_cartao cidade_chegada">
                <span class="sigla_cartao"><?php echo htmlspecialchars($passagem['codigo_destino']); ?></span>
                <span class="nome_cidade_cartao"><?php echo htmlspecialchars($passagem['cidade_destino']); ?></span>
            </div>
        </div>

        <div class="dados_cartao">
            <div class="dado_cartao dado_largo">
                <span class="rotulo_cartao">Passageiro</span>
                <span class="valor_cartao"><?php echo htmlspecialchars($nome); ?></span>
            </div>
            <div class="dado_cartao">
                <span class="rotulo_cartao">Voo</span>
                <span class="valor_cartao"><?php echo htmlspecialchars($passagem['codigo_voo']); ?></span>
            </div>
            <div class="dado_cartao">
                <span class="rotulo_cartao">Data</span>
                <span class="valor_cartao"><?php echo date("d/m/Y", strtotime($passagem['data_partida'])); ?></span>
            </div>
            <div class="dado_cartao">
                <span class="rotulo_cartao">Embarque</span>
                <span class="valor_cartao valor_destaque"><?php echo $hora_embarque; ?></span>
            </div>
            <div class="dado_cartao">
                <span class="rotulo_cartao">Partida</span>
                <span class="valor_cartao"><?php echo date("H:i", strtotime($passagem['data_partida'])); ?></span>
            </div>
            <div class="dado_cartao">
                <span class="rotulo_cartao">Portão</span>
                <span class="valor_cartao"><?php echo $portao; ?></span>
            </div>
            <div class="dado_cartao">
                <span class="rotulo_cartao">Assento</span>
                <span class="valor_cartao"><?php echo htmlspecialchars($assento); ?></span>
            </div>
            <div class="dado_cartao dado_largo">
                <span class="rotulo_cartao">Aeronave</span>
                <span class="valor_cartao"><?php echo htmlspecialchars($passagem['nome_avioes']); ?></span>
            </div>
        </div>

        <p class="aviso_cartao">O embarque encerra 15 minutos antes da partida.</p>

    </div>

    <div class="canhoto_cartao">
        <span class="rotulo_cartao">Voo</span>
        <span class="valor_canhoto"><?php echo htmlspecialchars($passagem['codigo_voo']); ?></span>
        <span class="rotulo_cartao">Assento</span>
        <span class="valor_canhoto valor_assento"><?php echo htmlspecialchars($assento); ?></span>
        <span class="rotulo_cartao">Portão</span>
        <span class="valor_canhoto"><?php echo $portao; ?></span>
        <div class="codigo_barras" data-codigo="<?php echo $localizador . $passagem['codigo_voo'] . $assento; ?>"></div>
        <span class="localizador"><?php echo $localizador; ?></span>
    </div>

    <span class="carimbo_cancelado">Cancelada</span>

</div>

<div class="botoes_cartao">
    <button type="button" class="botao_imprimir" onclick="window.print()">Imprimir cartão</button>
    <a href="minhas_passagens.php" class="link_voltar">Minhas passagens</a>
</div>

<?php include("../../includes/footer.php"); ?>
