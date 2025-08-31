<?php
session_start();

include("../includes/conexao.php"); 
if (!$mysqli) {
    die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
}

if(isset($_POST['login'])){
    $usuario = mysqli_real_escape_string($mysqli, $_POST['usuario']); 
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email='$usuario'";
    $result = mysqli_query($mysqli, $sql);
    if (!$result) {
        die("Erro na consulta SQL: " . mysqli_error($mysqli));
    }

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if($senha === $row['senha']){ 
            $_SESSION['usuario_id'] = $row['id'];
            $_SESSION['usuario_nome'] = $row['nome'];
            $_SESSION['logado'] = true;

            header("Location: ../produtos/listar_discos.php?status=success");
            exit();
        } else {
            header("Location: login.php?status=erro");
            exit();
        }
    } else {
        header("Location: login.php?status=erro");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>
