<?php

session_start();
include("../database/conexao.php");

if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] != "Administrador") {
    header("Location: ../view/index.php");
    exit;
}

if (isset($_GET['excluir'])) {

    $id = intval($_GET['excluir']);

    $sql = "DELETE FROM manutencao WHERE id_manutencao = $id";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Manutenção excluída.";

    header("Location: ../view/admin/manutencoes.php");
    exit;
}

$id = intval($_POST['id']);
$id_aviao = intval($_POST['aviao']);
$data = mysqli_real_escape_string($conexao, str_replace("T", " ", $_POST['data']));
$descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
$tipo = mysqli_real_escape_string($conexao, $_POST['tipo']);
$status = mysqli_real_escape_string($conexao, $_POST['status']);

if ($id == 0) {

    $sql = "INSERT INTO manutencao (data_manutencao, descricao_manutencao, tipo, status, id_avioes)
            VALUES ('$data', '$descricao', '$tipo', '$status', $id_aviao)";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Manutenção cadastrada.";

} else {

    $sql = "UPDATE manutencao
            SET data_manutencao = '$data', descricao_manutencao = '$descricao',
                tipo = '$tipo', status = '$status', id_avioes = $id_aviao
            WHERE id_manutencao = $id";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Manutenção atualizada.";

}

header("Location: ../view/admin/manutencoes.php");
exit;