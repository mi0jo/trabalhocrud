<?php
$host = "localhost";
$usuario = "root";
$pass = "";
$bdname = "loja_discos";


$mysqli = new mysqli("localhost", "root", "", "loja_discos");

if ($mysqli->connect_error) {
    die("Erro na conexão: " . $mysqli->connect_error);
}
?>
