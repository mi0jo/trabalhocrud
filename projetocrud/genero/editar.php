<?php
require_once '../includes/conexao.php';
require_once '../includes/auth.php';
requireLogin();

$error = '';
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header('Location: listar.php');
    exit();
}

// Buscar o gênero atual
$stmt = $mysqli->prepare("SELECT * FROM generos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$categoria = $result->fetch_assoc();

if (!$categoria && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = "Gênero não encontrado.";
}


// Atualizar se enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novoGenero = trim($_POST['genero'] ?? '');

    if (empty($novoGenero)) {
        $error = "Por favor, preencha o nome do gênero.";
    } else {
        $stmt = $mysqli->prepare("UPDATE generos SET genero = ? WHERE id = ?");
        $stmt->bind_param("si", $novoGenero, $id);

        if ($stmt->execute()) {
            header('Location: listar.php');
            exit();
        } else {
            $error = "Erro ao atualizar gênero: " . $mysqli->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Gênero - MusicStore</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link rel="stylesheet" href="../css/style.css">

</head>
<body>
<?php
include("../includes/navbar.php");

?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <div class="page-header">
        <h2 class="page-title">Editar Gênero Musical</h2>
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

        <form method="POST" action="editar.php?id=<?= $id ?>">
          <div class="form-group">
            <label for="nome_categoria">Nome do Gênero:</label>
            <input 
    type="text" 
    name="genero" 
    class="form-input" 
    required 
    placeholder="Digite o nome do gênero musical" 
    value="<?php echo htmlspecialchars($categoria['genero']); ?>"
>

          </div>
          
          <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Salvar Alterações
          </button>
        </form>
      </div>
    </div>
  </main>

  <footer class="footer">
    <p>&copy; 2023 MusicStore - Sistema de Gerenciamento</p>
  </footer>

  <script>
    // Menu mobile toggle
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarNav = document.getElementById('navbarNav');
    
    navbarToggle.addEventListener('click', () => {
      navbarNav.classList.toggle('active');
    });
    
    // Fechar menu ao clicar em um link
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        navbarNav.classList.remove('active');
      });
    });
  </script>
</body>
</html>