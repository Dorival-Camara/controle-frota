<?php

session_start();
include("../database/conexao.php");

if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] != "Administrador") {
    header("Location: ../view/index.php");
    exit;
}

if (isset($_GET['excluir'])) {

    $id = intval($_GET['excluir']);

    $sql = "SELECT id_voo FROM voo WHERE id_origem = $id OR id_destino = $id";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $_SESSION['erro'] = "Não dá para excluir: existem voos saindo ou chegando neste aeroporto.";
    } else {
        $sql = "DELETE FROM aeroporto WHERE id_aeroporto = $id";
        mysqli_query($conexao, $sql);
        $_SESSION['mensagem'] = "Aeroporto excluído.";
    }

    header("Location: ../view/admin/aeroportos.php");
    exit;
}

$id = intval($_POST['id']);
$nome = mysqli_real_escape_string($conexao, $_POST['nome']);
$codigo = mysqli_real_escape_string($conexao, strtoupper($_POST['codigo']));
$cidade = mysqli_real_escape_string($conexao,