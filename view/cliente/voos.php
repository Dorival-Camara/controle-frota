<?php

$perfil_pagina = "Cliente";
$titulo_pagina = "Voos";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$mensagem = "";
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}

$sql = "SELECT voo.*, origem.codigo_iata AS codigo_origem, origem.cidade AS cidade_origem,
               destino.codigo_iata AS codigo_destino, destino.cidade AS cidade_destino, avioes.capacidade
        FROM voo
        INNER JOIN aeroporto AS origem ON voo.id_origem = origem.id_aeroporto
        INNER JOIN aeroporto AS destino ON voo.id_destino = destino.id_aeroporto
        INNER JOIN avioes ON voo.id_avioes = avioes.id_avioes
        WHERE voo.status_voo = 'Programado'
        AND voo.data_partida >= NOW()
        ORDER BY voo.data_partida";
$resultado = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<h1 class="titulo_pagina">Voos disponíveis</h1>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<table class="tabela">
    <tr>
        <th>Voo</th>
        <th>De</th>
        <th>Para</th>
        <th>Partida</th>
        <th>Chegada</th>
        <th>Lugares livres</th>
        <th>Preço</th>
        <th></th>
    </tr>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <tr>
            <td colspan="8">Nenhum voo disponível no momento.</td>
        </tr>
    <?php } ?>

    <?php while ($voo = mysqli_fetch_assoc($resultado)) { ?>

        <?php
        $id_voo = $voo['id_voo'];
        $sql = "SELECT COUNT(*) AS total FROM passagem WHERE id_voo = $id_voo AND status_compra != 'Cancelada'";
        $contagem = mysqli_query($conexao, $sql);
        $linha = mysqli_fetch_assoc($contagem);
        $livres = $voo['capacidade'] - $linha['total'];
        ?>

        <tr>
            <td><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_voo']); ?></span></td>
            <td><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_origem']); ?></span> <?php echo htmlspecialchars($voo['cidade_origem']); ?></td>
            <td><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_destino']); ?></span> <?php echo htmlspecialchars($voo['cidade_destino']); ?></td>
            <td><?php echo date("d/m/Y H:i", strtotime($voo['data_partida'])); ?></td>
            <td><?php echo date("d/m/Y H:i", strtotime($voo['data_chegada'])); ?></td>
            <td><?php echo $livres; ?></td>
            <td>R$ <?php echo number_format($voo['preco_voo'], 2, ",", "."); ?></td>
            <td>
                <?php if ($livres > 0) { ?>
                    <a href="comprar.php?voo=<?php echo $voo['id_voo']; ?>" class="botao_comprar">Comprar</a>
                <?php } else { ?>
                    Lotado
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include("../../includes/footer.php"); ?>