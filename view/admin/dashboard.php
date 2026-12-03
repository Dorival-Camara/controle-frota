<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Início";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$sql = "SELECT COUNT(*) AS total FROM avioes WHERE status_avioes = 'Ativo'";
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_assoc($resultado);
$avioes_ativos = $linha['total'];

$sql = "SELECT COUNT(*) AS total FROM manutencao WHERE status != 'Concluída'";
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_assoc($resultado);
$manutencoes_abertas = $linha['total'];

$sql = "SELECT COUNT(*) AS total FROM voo WHERE status_voo = 'Programado'";
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_assoc($resultado);
$voos_programados = $linha['total'];

$sql = "SELECT COUNT(*) AS total FROM passagem WHERE status_compra != 'Cancelada'";
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_assoc($resultado);
$passagens_vendidas = $linha['total'];

$sql = "SELECT voo.codigo_voo, voo.data_partida, origem.codigo_iata AS codigo_origem, destino.codigo_iata AS codigo_destino, avioes.prefixo
        FROM voo
        INNER JOIN aeroporto AS origem ON voo.id_origem = origem.id_aeroporto
        INNER JOIN aeroporto AS destino ON voo.id_destino = destino.id_aeroporto
        INNER JOIN avioes ON voo.id_avioes = avioes.id_avioes
        WHERE voo.status_voo = 'Programado'
        ORDER BY voo.data_partida
        LIMIT 5";
$proximos = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<h1 class="titulo_pagina">Painel do administrador</h1>

<div class="cartoes">
    <div class="cartao cartao_avioes">
        <span class="icone_cartao"></span>
        <span class="numero_cartao"><?php echo $avioes_ativos; ?></span>
        <span class="nome_cartao">Aviões ativos</span>
    </div>
    <div class="cartao cartao_manutencoes">
        <span class="icone_cartao"></span>
        <span class="numero_cartao"><?php echo $manutencoes_abertas; ?></span>
        <span class="nome_cartao">Manutenções em aberto</span>
    </div>
    <div class="cartao cartao_voos">
        <span class="icone_cartao"></span>
        <span class="numero_cartao"><?php echo $voos_programados; ?></span>
        <span class="nome_cartao">Voos programados</span>
    </div>
    <div class="cartao cartao_passagens">
        <span class="icone_cartao"></span>
        <span class="numero_cartao"><?php echo $passagens_vendidas; ?></span>
        <span class="nome_cartao">Passagens vendidas</span>
    </div>
</div>

<div class="painel_embarque">

    <div class="topo_painel">
        <h2 class="titulo_painel_embarque">Próximos voos</h2>
        <span class="relogio_painel"><?php echo date("H:i"); ?></span>
    </div>

    <table class="quadro_voos">
        <tr>
            <th>Hora</th>
            <th>Data</th>
            <th>Voo</th>
            <th>Rota</th>
            <th>Avião</th>
            <th>Situação</th>
        </tr>

        <?php if (mysqli_num_rows($proximos) == 0) { ?>
            <tr>
                <td colspan="6" class="painel_vazio">Nenhum voo programado.</td>
            </tr>
        <?php } ?>

        <?php while ($voo = mysqli_fetch_assoc($proximos)) { ?>
            <tr>
                <td><span class="letreiro"><?php echo date("H:i", strtotime($voo['data_partida'])); ?></span></td>
                <td><span class="letreiro"><?php echo date("d/m", strtotime($voo['data_partida'])); ?></span></td>
                <td><span class="letreiro"><?php echo htmlspecialchars($voo['codigo_voo']); ?></span></td>
                <td><span class="letreiro"><?php echo htmlspecialchars($voo['codigo_origem']); ?></span> <span class="aviao_painel">✈&#xFE0E;</span> <span class="letreiro"><?php echo htmlspecialchars($voo['codigo_destino']); ?></span></td>
                <td><span class="letreiro"><?php echo htmlspecialchars($voo['prefixo']); ?></span></td>
                <td><span class="letreiro letreiro_situacao">PROGRAMADO</span></td>
            </tr>
        <?php } ?>
    </table>

</div>

<?php include("../../includes/footer.php"); ?>