<?php

session_start();
include("../database/conexao.php");

if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] != "Administrador") {
    header("Location: ../view/index.php");
    exit;
}

if (isset($_GET['excluir'])) {

    $id = intval($_GET['excluir']);

    $sql = "SELECT id_passagem FROM passagem WHERE id_voo = $id";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $_SESSION['erro'] = "Não dá para excluir: este voo tem passagens vendidas. Se ele não vai acontecer, mude o status para Cancelado.";
    } else {
        $sql = "DELETE FROM voo WHERE id_voo = $id";
        mysqli_query($conexao, $sql);
        $_SESSION['mensagem'] = "Voo excluído.";
    }

    header("Location: ../view/admin/voos.php");
    exit;
}

$id = intval($_POST['id']);
$codigo = mysqli_real_escape_string($conexao, strtoupper($_POST['codigo']));
$id_origem = intval($_POST['origem']);
$id_destino = intval($_POST['destino']);
$partida = mysqli_real_escape_string($conexao, str_replace("T", " ", $_POST['partida']));
$chegada = mysqli_real_escape_string($conexao, str_replace("T", " ", $_POST['chegada']));
$id_aviao = intval($_POST['aviao']);
$preco = floatval($_POST['preco']);
$status = mysqli_real_escape_string($conexao, $_POST['status']);

if ($id == 0) {
    $voltar = "../view/admin/voo_form.php";
} else {
    $voltar = "../view/admin/voo_form.php?id=$id";
}

if ($id_origem == $id_destino) {
    $_SESSION['erro'] = "A origem e o destino não podem ser o mesmo aeroporto.";
    header("Location: $voltar");
    exit;
}

if (strtotime($chegada) <= strtotime($partida)) {
    $_SESSION['erro'] = "A chegada tem que ser depois da partida.";
    header("Location: $voltar");
    exit;
}

$sql = "SELECT id_voo FROM voo WHERE codigo_voo = '$codigo' AND id_voo != $id";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    $_SESSION['erro'] = "Já existe um voo com o código $codigo.";
    header("Location: $voltar");
    exit;
}

if ($id == 0) {

    $sql = "INSERT INTO voo (codigo_voo, id_origem, id_destino, data_partida, data_chegada, preco_voo, status_voo, id_avioes)
            VALUES ('$codigo', $id_origem, $id_destino, '$partida', '$chegada', $preco, '$status', $id_aviao)";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Voo cadastrado.";

} else {

    $sql = "UPDATE voo
            SET codigo_voo = '$codigo', id_origem = $id_origem, id_destino = $id_destino,
                data_partida = '$partida', data_chegada = '$chegada', preco_voo = $preco,
                status_voo = '$status', id_avioes = $id_aviao
            WHERE id_voo = $id";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Voo atualizado.";

}

header("Location: ../view/admin/voos.php");
exit;