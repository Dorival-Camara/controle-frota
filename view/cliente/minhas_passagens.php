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

<h1 class="titulo_pagina">Minhas passagens</h1>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<table class="tabela">
    <tr>
        <th>Voo</th>
        <th>Rota</th>
        <th>Partida</th>
        <th>Assento</th>
        <th>Valor</th>
        <th>Compra</th>
        <th>Situação</th>
        <th></th>
    </tr>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <tr>
            <td colspan="8">Você ainda não comprou nenhuma passagem.</td>
        </tr>
    <?php } ?>

    <?php while ($passagem = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($passagem['codigo_voo']); ?></td>
            <td><?php echo $passagem['codigo_origem'] . " → " . $passagem['codigo_destino']; ?></td>
            <td><?php echo date("d/m/Y H:i", strtotime($passagem['data_partida'])); ?></td>
            <td>
                <?php if ($passagem['assento'] == "") { ?>
                    -
                <?php } else { ?>
                    <?php echo htmlspecialchars($passagem['assento']); ?>
                <?php } ?>
            </td>
            <td>R$ <?php echo number_format($passagem['valor_passagem'], 2, ",", "."); ?></td>
            <td><?php echo date("d/m/Y", strtotime($passagem['data_compra'])); ?></td>
            <td><?php echo htmlspecialchars($passagem['status_compra']); ?></td>
            <td class="acoes">
                <?php if ($passagem['status_compra'] != "Cancelada" && $passagem['status_voo'] == "Programado") { ?>
                    <a href="../../controller/passagem.php?cancelar=<?php echo $passagem['id_passagem']; ?>" class="link_excluir" onclick="return confirm('Cancelar esta passagem?')">Cancelar</a>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include("../../includes/footer.php"); ?>