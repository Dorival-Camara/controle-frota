<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Voos";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$mensagem = "";
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}

$erro = "";
if (isset($_SESSION['erro'])) {
    $erro = $_SESSION['erro'];
    unset($_SESSION['erro']);
}

$sql = "SELECT voo.*, origem.codigo_iata AS codigo_origem, destino.codigo_iata AS codigo_destino, avioes.prefixo
        FROM voo
        INNER JOIN aeroporto AS origem ON voo.id_origem = origem.id_aeroporto
        INNER JOIN aeroporto AS destino ON voo.id_destino = destino.id_aeroporto
        INNER JOIN avioes ON voo.id_avioes = avioes.id_avioes
        ORDER BY voo.data_partida DESC";
$resultado = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<div class="cabecalho_lista">
    <h1 class="titulo_pagina">Voos</h1>
    <a href="voo_form.php" class="botao_novo">Novo voo</a>
</div>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<table class="tabela">
    <tr>
        <th>Voo</th>
        <th>Rota</th>
        <th>Partida</th>
        <th>Chegada</th>
        <th>Avião</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <tr>
            <td colspan="7">Nenhum voo cadastrado.</td>
        </tr>
    <?php } ?>

    <?php while ($voo = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_voo']); ?></span></td>
            <td><span class="rota"><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_origem']); ?></span><span class="aviao_rota">✈&#xFE0E;</span><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_destino']); ?></span></span></td>
            <td><?php echo date("d/m/Y H:i", strtotime($voo['data_partida'])); ?></td>
            <td><?php echo date("d/m/Y H:i", strtotime($voo['data_chegada'])); ?></td>
            <td><span class="etiqueta"><?php echo htmlspecialchars($voo['prefixo']); ?></span></td>
            <td><span class="pilula" data-situacao="<?php echo htmlspecialchars($voo['status_voo']); ?>"><?php echo htmlspecialchars($voo['status_voo']); ?></span></td>
            <td class="acoes">
                <a href="voo_form.php?id=<?php echo $voo['id_voo']; ?>" class="link_editar">Editar</a>
                <a href="../../controller/voo.php?excluir=<?php echo $voo['id_voo']; ?>" class="link_excluir" onclick="return confirm('Excluir este voo?')">Excluir</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include("../../includes/footer.php"); ?>