<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Aeroportos";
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

$sql = "SELECT * FROM aeroporto ORDER BY cidade";
$resultado = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<div class="cabecalho_lista">
    <h1 class="titulo_pagina">Aeroportos</h1>
    <a href="aeroporto_form.php" class="botao_novo">Novo aeroporto</a>
</div>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<table class="tabela">
    <tr>
        <th>Código</th>
        <th>Nome</th>
        <th>Cidade</th>
        <th>Estado</th>
        <th>País</th>
        <th>Ações</th>
    </tr>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <tr>
            <td colspan="6">Nenhum aeroporto cadastrado.</td>
        </tr>
    <?php } ?>

    <?php while ($aeroporto = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><span class="etiqueta"><?php echo htmlspecialchars($aeroporto['codigo_iata']); ?></span></td>
            <td><?php echo htmlspecialchars($aeroporto['nome_aeroporto']); ?></td>
            <td><?php echo htmlspecialchars($aeroporto['cidade']); ?></td>
            <td><?php echo htmlspecialchars($aeroporto['estado'] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($aeroporto['pais']); ?></td>
            <td class="acoes">
                <a href="aeroporto_form.php?id=<?php echo $aeroporto['id_aeroporto']; ?>" class="link_editar">Editar</a>
                <a href="../../controller/aeroporto.php?excluir=<?php echo $aeroporto['id_aeroporto']; ?>" class="link_excluir" onclick="return confirm('Excluir este aeroporto?')">Excluir</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include("../../includes/footer.php"); ?>