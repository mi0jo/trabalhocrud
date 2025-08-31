<?php
require_once '../includes/conexao.php';
require_once '../includes/auth.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $genero = trim($_POST['genero'] ?? '');

    if (empty($genero)) {
        $error = "Por favor, preencha o nome do gênero.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO generos (genero) VALUES (?)");
        $stmt->bind_param("s", $genero);

        if ($stmt->execute()) {
            header('Location: listar.php');
            exit();
        } else {
            $error = "Erro ao cadastrar gênero: " . $mysqli->error;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Criar Gênero - MusicStore</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>
 
<?php

include("../includes/navbar.php");

?>
          
<main class="main-content">
  <div class="container">
    <div class="page-header">
      <h2 class="page-title">Cadastrar Novo Gênero Musical</h2>
      <a href="listar.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Voltar
      </a>
    </div>
    
    <div class="form-container">
      <?php if (!empty($error)): ?>
        <div class="alert alert-error">
          <i class="fas fa-exclamation-circle"></i>
          <?php echo $error; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="criar.php">
        <div class="form-group">
          <label for="genero">Nome do Gênero:</label>
          <input 
            type="text" 
            name="genero" 
            class="form-input" 
            required 
            placeholder="Digite o nome do gênero musical" 
            value="<?php echo isset($_POST['genero']) ? htmlspecialchars($_POST['genero']) : ''; ?>"
          >
        </div>

        <button type="submit" class="btn-submit">
          <i class="fas fa-save"></i> Cadastrar Gênero
        </button>
      </form>
    </div>
  </div>
</main>


  <footer class="footer">
    <p>&copy; 2023 MusicStore - Sistema de Gerenciamento</p>
  </footer>

  <script>
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarNav = document.getElementById('navbarNav');
    
    navbarToggle.addEventListener('click', () => {
      navbarNav.classList.toggle('active');
    });
    
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        navbarNav.classList.remove('active');
      });
    });
  </script>
</body>
</html>
