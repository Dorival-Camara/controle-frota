<?php

$perfil_pagina = "Cliente";
$titulo_pagina = "Minhas passagens";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$mensagem = "";
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}

$id_usuario = $_SESSION['id_usuario'];

$sql = "SELECT passagem.*, voo.codigo_voo, voo.data_partida, voo.status_voo,
               origem.codigo_iata AS codigo_origem, destino.codigo_iata AS codigo_destino
        FROM passagem
        INNER JOIN voo ON passagem.id_voo = voo.id_voo
        INNER JOIN aeroporto AS origem ON voo.id_origem = origem.id_aeroporto
        INNER JOIN aeroporto AS destino ON voo.id_destino = destino.id_aeroporto
        WHERE passagem.id_usuario = $id_usuario
        ORDER BY voo.data_partida DESC";
$resultado = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<div class="cabecalho_lista">
    <div>
        <h1 class="titulo_pagina">Minhas passagens</h1>
        <p class="subtitulo_pagina">Acompanhe suas viagens, abra o cartão de embarque ou cancele uma reserva.</p>
    </div>
    <a href="voos.php" class="botao_novo">Comprar passagem</a>
</div>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<?php if (mysqli_num_rows($resultado) == 0) { ?>
    <div class="aviso_vazio">
        <strong>Você ainda não comprou nenhuma passagem.</strong>
        <span>Escolha um destino e garanta seu assento.</span>
        <a href="voos.php" class="botao_comprar">Ver voos disponíveis</a>
    </div>
<?php } ?>

<div class="lista_passagens">
    <?php while ($passagem = mysqli_fetch_assoc($resultado)) { ?>
        <article class="cartao_passagem<?php if ($passagem['status_compra'] == "Cancelada") { echo " passagem_cancelada"; } ?>">

            <div class="rota_passagem">
                <span class="sigla_passagem"><?php echo htmlspecialchars($passagem['codigo_origem']); ?></span>
                <span class="traco_passagem"><span class="aviao_rota">✈&#xFE0E;</span></span>
                <span class="sigla_passagem"><?php echo htmlspecialchars($passagem['codigo_destino']); ?></span>
            </div>

            <dl class="dados_passagem">
                <div>
                    <dt>Voo</dt>
                    <dd><span class="etiqueta"><?php echo htmlspecialchars($passagem['codigo_voo']); ?></span></dd>
                </div>
                <div>
                    <dt>Partida</dt>
                    <dd><?php echo date("d/m/Y H:i", strtotime($passagem['data_partida'])); ?></dd>
                </div>
                <div>
                    <dt>Assento</dt>
                    <dd>
                        <?php if ($passagem['assento'] == "") { ?>
                            -
                        <?php } else { ?>
                            <span class="etiqueta"><?php echo htmlspecialchars($passagem['assento']); ?></span>
                        <?php } ?>
                    </dd>
                </div>
                <div>
                    <dt>Valor</dt>
                    <dd>R$ <?php echo number_format($passagem['valor_passagem'], 2, ",", "."); ?></dd>
                </div>
                <div>
                    <dt>Compra</dt>
                    <dd><?php echo date("d/m/Y", strtotime($passagem['data_compra'])); ?></dd>
                </div>
            </dl>

            <div class="fim_passagem">
                <span class="pilula" data-situacao="<?php echo htmlspecialchars($passagem['status_compra']); ?>"><?php echo htmlspecialchars($passagem['status_compra']); ?></span>
                <div class="acoes">
                    <?php if ($passagem['status_compra'] != "Cancelada") { ?>
                        <a href="cartao_embarque.php?passagem=<?php echo $passagem['id_passagem']; ?>" class="link_cartao">Cartão</a>
                    <?php } ?>
                    <?php if ($passagem['status_compra'] != "Cancelada" && $passagem['status_voo'] == "Programado") { ?>
                        <a href="../../controller/passagem.php?cancelar=<?php echo $passagem['id_passagem']; ?>" class="link_excluir link_cancelar" onclick="return confirm('Cancelar esta passagem?')">Cancelar</a>
                    <?php } ?>
                </div>
            </div>

        </article>
    <?php } ?>
</div>

<?php include("../../includes/footer.php"); ?>
