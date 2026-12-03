<?php

session_start();
include("../database/conexao.php");

if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] != "Cliente") {
    header("Location: ../view/index.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

if (isset($_GET['cancelar'])) {

    $id = intval($_GET['cancelar']);

    $sql = "UPDATE passagem SET status_compra = 'Cancelada', assento = NULL
            WHERE id_passagem = $id AND id_usuario = $id_usuario";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Passagem cancelada.";

    header("Location: ../view/cliente/minhas_passagens.php");
    exit;
}

if (!isset($_POST['voo']) || !isset($_POST['assento'])) {
    header("Location: ../view/cliente/voos.php");
    exit;
}

$id_voo = intval($_POST['voo']);
$assento = mysqli_real_escape_string($conexao, $_POST['assento']);

$sql = "SELECT preco_voo FROM voo WHERE id_voo = $id_voo AND status_voo = 'Programado' AND data_partida >= NOW()";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: ../view/cliente/voos.php");
    exit;
}

$voo = mysqli_fetch_assoc($resultado);
$valor = $voo['preco_voo'];

$sql = "SELECT id_passagem FROM passagem WHERE id_voo = $id_voo AND assento = '$assento'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    $_SESSION['erro'] = "O assento $assento acabou de ser ocupado. Escolha outro.";
    header("Location: ../view/cliente/comprar.php?voo=$id_voo");
    exit;
}

$sql = "INSERT INTO passagem (data_compra, status_compra, assento, valor_passagem, id_usuario, id_voo)
        VALUES (NOW(), 'Confirmada', '$assento', $valor, $id_usuario, $id_voo)";
mysqli_query($conexao, $sql);

$_SESSION['mensagem'] = "Compra confirmada! Seu assento é o $assento.";
header("Location: ../view/cliente/cartao_embarque.php?passagem=" . mysqli_insert_id($conexao));
exit;