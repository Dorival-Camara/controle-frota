<?php

$perfil_pagina = "Administrador";
$titulo_pagina = "Manutenção";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$id = "";
$data = "";
$descricao = "";
$tipo = "Preventiva";
$status = "Agendada";
$id_aviao = "";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM manutencao WHERE id_manutencao = $id";
    $resultado = mysqli_query($conexao, $sql);
    $manutencao = mysqli_fetch_assoc($resultado);

    $data = date('Y-m-d\TH:i', strtotime($manutencao['data_manutencao']));
    $descricao = $manutencao['descricao_manutencao'];
    $tipo = $manutencao['tipo'];
    $status = $manutencao['status'];
    $id_aviao = $manutencao['id_avioes'];
}

$sql = "SELECT id_avioes, prefixo, nome_avioes FROM avioes ORDER BY prefixo";
$avioes = mysqli_query($conexao, $sql);

include("../../includes/header.php");

?>

<?php if ($id == "") { ?>
    <h1 class="titulo_pagina">Nova manutenção</h1>
<?php } else { ?>
    <h1 class="titulo_pagina">Editar manutenção</h1>
<?php } ?>

<form action="../../controller/manutencao.php" method="POST" class="formulario">

    <input type="hidden" name="id" value="<?php echo $id; ?>">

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
        <label for="data">Data e hora</label>
        <input type="datetime-local" name="data" id="data" class="campo" value="<?php echo $data; ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="descricao">Descrição</label>
        <input type="text" name="descricao" id="descricao" class="campo" maxlength="255" placeholder="Ex.: Troca dos pneus do trem de pouso" value="<?php echo htmlspecialchars($descricao); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="tipo">Tipo</label>
        <select name="tipo" id="tipo" class="campo" required>
            <option value="Preventiva" <?php if ($tipo == "Preventiva") { echo "selected"; } ?>>Preventiva</option>
            <option value="Corretiva" <?php if ($tipo == "Corretiva") { echo "selected"; } ?>>Corretiva</option>
        </select>
    </div>

    <div class="grupo_campo">
        <label for="status">Status</label>
        <select name="status" id="status" class="campo" required>
            <option value="Agendada" <?php if ($status == "Agendada") { echo "selected"; } ?>>Agendada</option>
            <option value="Em Andamento" <?php if ($status == "Em Andamento") { echo "selected"; } ?>>Em Andamento</option>
            <option value="Concluída" <?php if ($status == "Concluída") { echo "selected"; } ?>>Concluída</option>
        </select>
    </div>

    <div class="botoes_formulario">
        <button type="submit" class="botao_salvar">Salvar</button>
        <a href="manutencoes.php" class="link_voltar">Voltar</a>
    </div>

</form>

<?php include("../../includes/footer.php"); ?>