<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login/login.php');
        exit();
    }
}

function getUsuario() {
    return $_SESSION['usuario_nome'] ?? 'Visitante';
}
?>
