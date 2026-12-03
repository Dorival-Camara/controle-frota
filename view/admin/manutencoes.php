<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Manutenções";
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

$sql = "SELECT manutencao.*, avioes.prefixo, avioes.nome_avioes
        FROM manutencao
        INNER JOIN avioes ON manutencao.id_avioes = avioes.id_avioes
        ORDER BY manutencao.data_manutencao DESC";
$resultado = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<div class="cabecalho_lista">
    <h1 class="titulo_pagina">Manutenções</h1>
    <a href="manutencao_form.php" class="botao_novo">Nova manutenção</a>
</div>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<table class="tabela">
    <tr>
        <th>Data</th>
        <th>Avião</th>
        <th>Descrição</th>
        <th>Tipo</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <tr>
            <td colspan="6">Nenhuma manutenção cadastrada.</td>
        </tr>
    <?php } ?>

    <?php while ($manutencao = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?php echo date("d/m/Y H:i", strtotime($manutencao['data_manutencao'])); ?></td>
            <td class="sem_quebra"><span class="etiqueta"><?php echo htmlspecialchars($manutencao['prefixo']); ?></span> <?php echo htmlspecialchars($manutencao['nome_avioes']); ?></td>
            <td><?php echo htmlspecialchars($manutencao['descricao_manutencao']); ?></td>
            <td><?php echo htmlspecialchars($manutencao['tipo']); ?></td>
            <td><span class="pilula" data-situacao="<?php echo htmlspecialchars($manutencao['status']); ?>"><?php echo htmlspecialchars($manutencao['status']); ?></span></td>
            <td class="acoes">
                <a href="manutencao_form.php?id=<?php echo $manutencao['id_manutencao']; ?>" class="link_editar">Editar</a>
                <a href="../../controller/manutencao.php?excluir=<?php echo $manutencao['id_manutencao']; ?>" class="link_excluir" onclick="return confirm('Excluir esta manutenção?')">Excluir</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include("../../includes/footer.php"); ?>