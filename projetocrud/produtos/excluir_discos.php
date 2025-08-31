<?php
require_once '../includes/conexao.php';
require_once '../includes/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar_discos.php');
    exit();
}

if ($mysqli->query("DELETE FROM discos WHERE id = $id")) {
    header('Location: listar_discos.php');
    exit();
} else {
    echo "Erro ao excluir: " . $mysqli->error;
}
?>
