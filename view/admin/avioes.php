<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Aviões";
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

$sql = "SELECT avioes.*, categoria.nome_categoria
        FROM avioes
        INNER JOIN categoria ON avioes.id_categoria = categoria.id_categoria
        ORDER BY avioes.prefixo";
$resultado = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<div class="cabecalho_lista">
    <h1 class="titulo_pagina">Aviões</h1>
    <a href="aviao_form.php" class="botao_novo">Novo avião</a>
</div>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<table class="tabela">
    <tr>
        <th>Prefixo</th>
        <th>Modelo</th>
        <th>Categoria</th>
        <th>Capacidade</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <tr>
            <td colspan="6">Nenhum avião cadastrado.</td>
        </tr>
    <?php } ?>

    <?php while ($aviao = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><span class="etiqueta"><?php echo htmlspecialchars($aviao['prefixo']); ?></span></td>
            <td><?php echo htmlspecialchars($aviao['nome_avioes']); ?></td>
            <td><?php echo htmlspecialchars($aviao['nome_categoria']); ?></td>
            <td><?php echo $aviao['capacidade']; ?></td>
            <td><span class="pilula" data-situacao="<?php echo htmlspecialchars($aviao['status_avioes']); ?>"><?php echo htmlspecialchars($aviao['status_avioes']); ?></span></td>
            <td class="acoes">
                <a href="aviao_form.php?id=<?php echo $aviao['id_avioes']; ?>" class="link_editar">Editar</a>
                <a href="../../controller/aviao.php?excluir=<?php echo $aviao['id_avioes']; ?>" class="link_excluir" onclick="return confirm('Excluir este avião?')">Excluir</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include("../../includes/footer.php"); ?>