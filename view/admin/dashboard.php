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
    <div class="cartao">
        <span class="numero_cartao"><?php echo $avioes_ativos; ?></span>
        <span class="nome_cartao">Aviões ativos</span>
    </div>
    <div class="cartao">
        <span class="numero_cartao"><?php echo $manutencoes_abertas; ?></span>
        <span class="nome_cartao">Manutenções em aberto</span>
    </div>
    <div class="cartao">
        <span class="numero_cartao"><?php echo $voos_programados; ?></span>
        <span class="nome_cartao">Voos programados</span>
    </div>
    <div class="cartao">
        <span class="numero_cartao"><?php echo $passagens_vendidas; ?></span>
        <span class="nome_cartao">Passagens vendidas</span>
    </div>
</div>

<h2 class="subtitulo_painel">Próximos voos</h2>

<table class="tabela">
    <tr>
        <th>Voo</th>
        <th>Rota</th>
        <th>Partida</th>
        <th>Avião</th>
    </tr>

    <?php if (mysqli_num_rows($proximos) == 0) { ?>
        <tr>
            <td colspan="4">Nenhum voo programado.</td>
        </tr>
    <?php } ?>

    <?php while ($voo = mysqli_fetch_assoc($proximos)) { ?>
        <tr>
            <td><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_voo']); ?></span></td>
            <td><span class="rota"><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_origem']); ?></span><span class="aviao_rota">✈&#xFE0E;</span><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_destino']); ?></span></span></td>
            <td><?php echo date("d/m/Y H:i", strtotime($voo['data_partida'])); ?></td>
            <td><span class="etiqueta"><?php echo htmlspecialchars($voo['prefixo']); ?></span></td>
        </tr>
    <?php } ?>
</table>

<?php include("../../includes/footer.php"); ?>