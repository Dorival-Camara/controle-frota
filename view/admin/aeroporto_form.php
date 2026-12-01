<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Aeroporto";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$id = "";
$nome = "";
$codigo = "";
$cidade = "";
$estado = "";
$pais = "Brasil";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM aeroporto WHERE id_aeroporto = $id";
    $resultado = mysqli_query($conexao, $sql);
    $aeroporto = mysqli_fetch_assoc($resultado);

    $nome = $aeroporto['nome_aeroporto'];
    $codigo = $aeroporto['codigo_iata'];
    $cidade = $aeroporto['cidade'];
    $estado = $aeroporto['estado'] ?? "";
    $pais = $aeroporto['pais'];
}

$erro = "";
if (isset($_SESSION['erro'])) {
    $erro = $_SESSION['erro'];
    unset($_SESSION['erro']);
}

include("../../includes/header.php");

?>

<?php if ($id == "") { ?>
    <h1 class="titulo_pagina">Novo aeroporto</h1>
<?php } else { ?>
    <h1 class="titulo_pagina">Editar aeroporto</h1>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<form action="../../controller/aeroporto.php" method="POST" class="formulario">

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="grupo_campo">
        <label for="nome">Nome</label>
        <input type="text" name="nome" id="nome" class="campo" maxlength="100" value="<?php echo htmlspecialchars($nome); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="codigo">Código IATA</label>
        <input type="text" name="codigo" id="codigo" class="campo" maxlength="3" placeholder="Ex.: GRU" value="<?php echo htmlspecialchars($codigo); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="cidade">Cidade</label>
        <input type="text" name="cidade" id="cidade" class="campo" maxlength="100" value="<?php echo htmlspecialchars($cidade); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="estado">Estado</label>
        <input type="text" name="estado" id="estado" class="campo" maxlength="50" value="<?php echo htmlspecialchars($estado); ?>">
    </div>

    <div class="grupo_campo">
        <label for="pais">País</label>
        <input type="text" name="pais" id="pais" class="campo" maxlength="50" value="<?php echo htmlspecialchars($pais); ?>" required>
    </div>

    <div class="botoes_formulario">
        <button type="submit" class="botao_salvar">Salvar</button>
        <a href="aeroportos.php" class="link_voltar">Voltar</a>
    </div>

</form>