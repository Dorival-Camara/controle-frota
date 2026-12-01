<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Voo";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$id = "";
$codigo = "";
$id_origem = "";
$id_destino = "";
$partida = "";
$chegada = "";
$preco = "";
$status = "Programado";
$id_aviao = "";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM voo WHERE id_voo = $id";
    $resultado = mysqli_query($conexao, $sql);
    $voo = mysqli_fetch_assoc($resultado);

    $codigo = $voo['codigo_voo'];
    $id_origem = $voo['id_origem'];
    $id_destino = $voo['id_destino'];
    $partida = date('Y-m-d\TH:i', strtotime($voo['data_partida']));
    $chegada = date('Y-m-d\TH:i', strtotime($voo['data_chegada']));
    $preco = $voo['preco_voo'];
    $status = $voo['status_voo'];
    $id_aviao = $voo['id_avioes'];
}

$erro = "";
if (isset($_SESSION['erro'])) {
    $erro = $_SESSION['erro'];
    unset($_SESSION['erro']);
}

$sql = "SELECT id_aeroporto, codigo_iata, cidade FROM aeroporto ORDER BY cidade";
$origens = mysqli_query($conexao, $sql);
$destinos = mysqli_query($conexao, $sql);

$sql = "SELECT id_avioes, prefixo, nome_avioes FROM avioes WHERE capacidade > 0 ORDER BY prefixo";
$avioes = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<?php if ($id == "") { ?>
    <h1 class="titulo_pagina">Novo voo</h1>
<?php } else { ?>
    <h1 class="titulo_pagina">Editar voo</h1>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<form action="../../controller/voo.php" method="POST" class="formulario">

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="grupo_campo">
        <label for="codigo">Código do voo</label>
        <input type="text" name="codigo" id="codigo" class="campo" maxlength="10" placeholder="Ex.: JC1003" value="<?php echo htmlspecialchars($codigo); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="origem">Origem</label>
        <select name="origem" id="origem" class="campo" required>
            <option value="">Escolha a origem</option>
            <?php while ($aeroporto = mysqli_fetch_assoc($origens)) { ?>
                <option value="<?php echo $aeroporto['id_aeroporto']; ?>" <?php if ($aeroporto['id_aeroporto'] == $id_origem) { echo "selected"; } ?>><?php echo htmlspecialchars($aeroporto['codigo_iata'] . " - " . $aeroporto['cidade']); ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="grupo_campo">
        <label for="destino">Destino</label>
        <select name="destino" id="destino" class="campo" required>
            <option value="">Escolha o destino</option>
            <?php while ($aeroporto = mysqli_fetch_assoc($destinos)) { ?>
                <option value="<?php echo $aeroporto['id_aeroporto']; ?>" <?php if ($aeroporto['id_aeroporto'] == $id_destino) { echo "selected"; } ?>><?php echo htmlspecialchars($aeroporto['codigo_iata'] . " - " . $aeroporto['cidade']); ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="grupo_campo">
        <label for="partida">Partida</label>
        <input type="datetime-local" name="partida" id="partida" class="campo" value="<?php echo $partida; ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="chegada">Chegada</label>
        <input type="datetime-local" name="chegada" id="chegada" class="campo" value="<?php echo $chegada; ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="aviao">Avião</label>
        <select name="aviao" id="aviao" class="campo" required>
            <option value="">Escolha o avião</option>
            <?php while ($aviao = mysqli_fetch_assoc($avioes)) { ?>
                <option value="<?php echo $aviao['id_avioes']; ?>" <?php if ($aviao['id_avioes'] == $id_aviao) { echo "selected"; } ?>><?php echo htmlspecialchars($aviao['prefixo'] . " - " . $aviao['nome_avioes']); ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="grupo_campo">
        <label for="preco">Preço da passagem (R$)</label>
        <input type="number" name="preco" id="preco" class="campo" min="0" step="0.01" placeholder="Ex.: 489.90" value="<?php echo $preco; ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="status">Status</label>
        <select name="status" id="status" class="campo" required>
            <option value="Programado" <?php if ($status == "Programado") { echo "selected"; } ?>>Programado</option>
            <option value="Em Voo" <?php if ($status == "Em Voo") { echo "selected"; } ?>>Em Voo</option>
            <option value="Concluído" <?php if ($status == "Concluído") { echo "selected"; } ?>>Concluído</option>
            <option value="Cancelado" <?php if ($status == "Cancelado") { echo "selected"; } ?>>Cancelado</option>
        </select>
    </div>

    <div class="botoes_formulario">
        <button type="submit" class="botao_salvar">Salvar</button>
        <a href="voos.php" class="link_voltar">Voltar</a>
    </div>

</form>

<?php include("../../includes/footer.php"); ?>