<?php

session_start();
include("../database/conexao.php");

if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] != "Administrador") {
    header("Location: ../view/index.php");
    exit;
}

if (isset($_GET['excluir'])) {

    $id = intval($_GET['excluir']);

    $sql = "SELECT id_voo FROM voo WHERE id_avioes = $id";
    $voos = mysqli_query($conexao, $sql);

    $sql = "SELECT id_manutencao FROM manutencao WHERE id_avioes = $id";
    $manutencoes = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($voos) > 0) {
        $_SESSION['erro'] = "Não dá para excluir: este avião tem voos cadastrados.";
    } else if (mysqli_num_rows($manutencoes) > 0) {
        $_SESSION['erro'] = "Não dá para excluir: este avião tem manutenções cadastradas.";
    } else {
        $sql = "DELETE FROM avioes WHERE id_avioes = $id";
        mysqli_query($conexao, $sql);
        $_SESSION['mensagem'] = "Avião excluído.";
    }

    header("Location: ../view/admin/avioes.php");
    exit;
}

$id = intval($_POST['id']);
$prefixo = mysqli_real_escape_string($conexao, strtoupper($_POST['prefixo']));
$nome = mysqli_real_escape_string($conexao, $_POST['nome']);
$descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
$capacidade = intval($_POST['capacidade']);
$status = mysqli_real_escape_string($conexao, $_POST['status']);
$id_categoria = intval($_POST['categoria']);

$sql = "SELECT id_avioes FROM avioes WHERE prefixo = '$prefixo' AND id_avioes != $id";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    $_SESSION['erro'] = "Já existe um avião com o prefixo $prefixo.";
    if ($id == 0) {
        header("Location: ../view/admin/aviao_form.php");
    } else {
        header("Location: ../view/admin/aviao_form.php?id=$id");
    }
    exit;
}

if ($id == 0) {

    $sql = "INSERT INTO avioes (prefixo, nome_avioes, descricao_avioes, capacidade, status_avioes, id_categoria)
            VALUES ('$prefixo', '$nome', '$descricao', $capacidade, '$status', $id_categoria)";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Avião cadastrado.";

} else {

    $sql = "UPDATE avioes
            SET prefixo = '$prefixo', nome_avioes = '$nome', descricao_avioes = '$descricao',                 capacidade = $capacidade, status_avioes = '$status', id_categoria = $id_categoria
            WHERE id_avioes = $id";
    mysqli_query($conexao, $sql);
    $_SESSION['mensagem'] = "Avião atualizado.";

}

header("Location: ../view/admin/avioes.php");
exit;