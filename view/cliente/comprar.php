<?php

$perfil_pagina = "Cliente";
$titulo_pagina = "Comprar passagem";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

if (!isset($_GET['voo'])) {
    header("Location: voos.php");
    exit;
}

$id_voo = intval($_GET['voo']);

$sql = "SELECT voo.*, origem.codigo_iata AS codigo_origem, origem.cidade AS cidade_origem,
               destino.codigo_iata AS codigo_destino, destino.cidade AS cidade_destino,
               avioes.capacidade, avioes.nome_avioes
        FROM voo
        INNER JOIN aeroporto AS origem ON voo.id_origem = origem.id_aeroporto
        INNER JOIN aeroporto AS destino ON voo.id_destino = destino.id_aeroporto
        INNER JOIN avioes ON voo.id_avioes = avioes.id_avioes
        WHERE voo.id_voo = $id_voo AND voo.status_voo = 'Programado' AND voo.data_partida >= NOW()";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: voos.php");
    exit;
}

$voo = mysqli_fetch_assoc($resultado);

$sql = "SELECT assento FROM passagem WHERE id_voo = $id_voo AND status_compra != 'Cancelada'";
$resultado = mysqli_query($conexao, $sql);

$ocupados = array();
while ($passagem = mysqli_fetch_assoc($resultado)) {
    $ocupados[] = $passagem['assento'];
}

$erro = "";
if (isset($_SESSION['erro'])) {
    $erro = $_SESSION['erro'];
    unset($_SESSION['erro']);
}

$letras = array("A", "B", "C", "D", "E", "F");
$filas = ceil($voo['capacidade'] / 6);
$contador = 0;

include("../../includes/header.php");

?>

<h1 class="titulo_pagina">Escolha seu assento</h1>

<?php if ($erro != "") { ?>
    <div class="aviso_erro"><?php echo $erro; ?></div>
<?php } ?>

<div class="area_compra">

<div class="resumo_voo">
    <p><span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_voo']); ?></span> · <?php echo htmlspecialchars($voo['nome_avioes']); ?></p>
    <p class="rota"><?php echo htmlspecialchars($voo['cidade_origem']); ?> <span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_origem']); ?></span> <span class="aviao_rota">✈&#xFE0E;</span> <?php echo htmlspecialchars($voo['cidade_destino']); ?> <span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_destino']); ?></span></p>
    <p>Partida: <?php echo date("d/m/Y H:i", strtotime($voo['data_partida'])); ?></p>
    <p class="preco_resumo">R$ <?php echo number_format($voo['preco_voo'], 2, ",", "."); ?></p>
</div>

<form action="../../controller/passagem.php" method="POST">

    <input type="hidden" name="voo" value="<?php echo $id_voo; ?>">

    <div class="mapa_assentos">

        <?php for ($fila = 1; $fila <= $filas; $fila++) { ?>
            <div class="fileira">

                <span class="numero_fileira"><?php echo $fila; ?></span>

                <?php for ($i = 0; $i < 6; $i++) { ?>

                    <?php
                    $contador++;
                    $assento = str_pad($fila, 2, "0", STR_PAD_LEFT) . $letras[$i];
                    ?>

                    <?php if ($i == 3) { ?>
                        <span class="corredor"></span>
                    <?php } ?>

                    <?php if ($contador > $voo['capacidade']) { ?>
                        <span class="sem_assento"></span>
                    <?php } else if (in_array($assento, $ocupados)) { ?>
                        <span class="assento assento_ocupado"><?php echo $letras[$i]; ?></span>
                    <?php } else { ?>
                        <label class="assento">
                            <input type="radio" name="assento" value="<?php echo $assento; ?>" required>
                            <span><?php echo $letras[$i]; ?></span>
                        </label>
                    <?php } ?>

                <?php } ?>

            </div>
        <?php } ?>

    </div>

    <div class="legenda">
        <span><span class="quadrado_livre"></span> Livre</span>
        <span><span class="quadrado_ocupado"></span> Ocupado</span>
        <span><span class="quadrado_escolhido"></span> Escolhido</span>
    </div>

    <div class="botoes_formulario">
        <button type="submit" class="botao_salvar">Confirmar compra</button>
        <a href="voos.php" class="link_voltar">Voltar</a>
    </div>

</form>

</div>

<?php include("../../includes/footer.php"); ?>