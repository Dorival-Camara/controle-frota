<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Avião";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$id = "";
$prefixo = "";
$nome = "";
$descricao = "";
$capacidade = "";
$status = "Ativo";
$id_categoria = "";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM avioes WHERE id_avioes = $id";
    $resultado = mysqli_query($conexao, $sql);
    $aviao = mysqli_fetch_assoc($resultado);

    $prefixo = $aviao['prefixo'];
    $nome = $aviao['nome_avioes'];
    $descricao = $aviao['descricao_avioes'] ?? "";
    $capacidade = $aviao['capacidade'];
    $status = $aviao['status_avioes'];
    $id_categoria = $aviao['id_categoria'];
}

$erro = "";
if (isset($_SESSION['erro'])) {
    $erro = $_SESSION['erro'];
    unset($_SESSION['erro']);
}

$sql = "SELECT * FROM categoria ORDER BY nome_categoria";
$categorias = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<?php if ($id == "") { ?>
    <h1 class="titulo_pagina">Novo avião</h1>
<?php } else { ?>
    <h1 class="titulo_pagina">Editar avião</h1>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<form action="../../controller/aviao.php" method="POST" class="formulario">

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="grupo_campo">
        <label for="prefixo">Prefixo</label>
        <input type="text" name="prefixo" id="prefixo" class="campo" maxlength="10" placeholder="Ex.: PR-GXA" value="<?php echo htmlspecialchars($prefixo); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="nome">Modelo</label>
        <input type="text" name="nome" id="nome" class="campo" maxlength="100" placeholder="Ex.: Boeing 737-800" value="<?php echo htmlspecialchars($nome); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="descricao">Descrição</label>
        <input type="text" name="descricao" id="descricao" class="campo" maxlength="255" value="<?php echo htmlspecialchars($descricao); ?>">
    </div>

    <div class="grupo_campo">
        <label for="capacidade">Capacidade (passageiros)</label>
        <input type="number" name="capacidade" id="capacidade" class="campo" min="0" value="<?php echo $capacidade; ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="categoria">Categoria</label>
        <select name="categoria" id="categoria" class="campo" required>
            <option value="">Escolha a categoria</option>
            <?php while ($categoria = mysqli_fetch_assoc($categorias)) { ?>
                <?php if ($categoria['id_categoria'] == $id_categoria) { ?>
                    <option value="<?php echo $categoria['id_categoria']; ?>" selected><?php echo htmlspecialchars($categoria['nome_categoria']); ?></option>
                <?php } else { ?>
                    <option value="<?php echo $categoria['id_categoria']; ?>"><?php echo htmlspecialchars($categoria['nome_categoria']); ?></option>
                <?php } ?>
            <?php } ?>
        </select>
    </div>

    <div class="grupo_campo">
        <label for="status">Status</label>
        <select name="status" id="status" class="campo" required>
            <option value="Ativo" <?php if ($status == "Ativo") { echo "selected"; } ?>>Ativo</option>
            <option value="Em Manutenção" <?php if ($status == "Em Manutenção") { echo "selected"; } ?>>Em Manutenção</option>
            <option value="Inativo" <?php if ($status == "Inativo") { echo "selected"; } ?>>Inativo</option>
        </select>
    </div>

    <div class="botoes_formulario">
        <button type="submit" class="botao_salvar">Salvar</button>
        <a href="avioes.php" class="link_voltar">Voltar</a>
    </div>

</form>

<?php include("../../includes/footer.php"); ?>