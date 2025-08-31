<?php
require_once '../includes/conexao.php';
require_once '../includes/auth.php';
requireLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: listar_discos.php?error=ID inválido");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT d.*, g.genero FROM discos d JOIN generos g ON d.id_genero = g.id WHERE d.id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$disco = $result->fetch_assoc();

if (!$disco) {
    header("Location: listar_discos.php?error=Disco não encontrado");
    exit();
}

$generos = $mysqli->query("SELECT * FROM generos ORDER BY genero");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $artista = $_POST['artista'];
    $id_genero = $_POST['id_genero'];
    $preco = $_POST['preco'];
    $disponibilidade = $_POST['disponibilidade'];

    try {
        $stmt = $mysqli->prepare("UPDATE discos SET titulo=?, artista=?, id_genero=?, preco=?, disponibilidade=? WHERE id=?");
        
        if (!$stmt) {
            throw new Exception("Erro no prepare: " . $mysqli->error);
        }
        
        $stmt->bind_param("ssidsi", $titulo, $artista, $id_genero, $preco, $disponibilidade, $id);
        
        if ($stmt->execute()) {
            header('Location: listar_discos.php?success=1');
            exit();
        } else {
            throw new Exception("Erro no execute: " . $stmt->error);
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
        error_log($error);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Disco - MusicStore</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
              <link rel="stylesheet" href="../css/style.css">

</head>
<body>
 <?php
include("../includes/navbar.php");

?>
  
  <div class="container">
    <div class="page-header">
      <h2 class="page-title">Editar Disco</h2>
      <a href="listar_discos.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Voltar
      </a>
    </div>
    
    <div class="form-container">
      <?php if (isset($error)): ?>
        <div class="alert alert-error">
          <i class="fas fa-exclamation-circle"></i>
          <strong>Erro:</strong> <?php echo $error; ?>
          <br><small>Verifique se a tabela 'discos' existe e se as colunas estão corretas.</small>
        </div>
        
        <div class="debug-info">
          <strong>Informações para debug:</strong><br>
          - Tabela deve se chamar: discos<br>
          - Colunas necessárias: titulo, artista, id_genero, preco, disponibilidade<br>
          - Verifique se o MySQL está funcionando<br>
          - Confirme as permissões do usuário do banco
        </div>
      <?php endif; ?>
      
      <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i>
          Disco atualizado com sucesso!
        </div>
      <?php endif; ?>
      
      <form method="POST" action="editar_discos.php?id=<?= $id ?>">
        <input type="hidden" name="id" value="<?php echo $disco['id']; ?>">
        
        <div class="form-group">
          <label class="form-label">Título do Disco:</label>
          <input type="text" name="titulo" 
                 value="<?php echo htmlspecialchars($disco['titulo']); ?>" 
                 class="form-input" required
                 placeholder="Digite o título do disco"
                 maxlength="200">
        </div>
        
        <div class="form-group">
          <label class="form-label">Artista/Banda:</label>
          <input type="text" name="artista" 
                 value="<?php echo htmlspecialchars($disco['artista']); ?>" 
                 class="form-input" required
                 placeholder="Digite o nome do artista ou banda"
                 maxlength="200">
        </div>
        
        <div class="form-group">
          <label class="form-label">Gênero Musical:</label>
          <select name="id_genero" class="form-input form-select" required>
            <option value="">Selecione o gênero musical</option>
            <?php 
            if ($generos && $generos->num_rows > 0) {
                while($genero = $generos->fetch_assoc()): 
                    $selected = ($genero['id'] == $disco['id_genero']) ? 'selected' : '';
            ?>
              <option value="<?php echo $genero['id']; ?>" <?php echo $selected; ?>>
                <?php echo htmlspecialchars($genero['genero']); ?>
              </option>
            <?php 
                endwhile;
            } else {
                echo '<option value="">Nenhum gênero cadastrado</option>';
            }
            ?>
          </select>
        </div>
        
        <div class="form-group">
          <label class="form-label">Preço (R$):</label>
          <input type="number" name="preco" step="0.01" min="0.01"
                 value="<?php echo number_format($disco['preco'], 2, '.', ''); ?>" 
                 class="form-input" required>
        </div>
        
        <div class="form-group">
          <label class="form-label">Disponibilidade:</label>
          <div class="radio-group">
            <label class="radio-option">
              <input type="radio" name="disponibilidade" value="disponivel" 
                <?php echo ($disco['disponibilidade'] == 'disponivel') ? 'checked' : ''; ?> required> 
              <i class="fas fa-check-circle"></i> Disponível
            </label>
            <label class="radio-option">
              <input type="radio" name="disponibilidade" value="indisponivel" 
                <?php echo ($disco['disponibilidade'] == 'indisponivel') ? 'checked' : ''; ?>> 
              <i class="fas fa-times-circle"></i> Indisponível
            </label>
          </div>
        </div>
        
        <button type="submit" class="btn-submit">
          <i class="fas fa-save"></i> Salvar Alterações
        </button>
      </form>
    </div>
  </div>

  <script>
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarNav = document.getElementById('navbarNav');
    
    if (navbarToggle && navbarNav) {
      navbarToggle.addEventListener('click', () => {
        navbarNav.classList.toggle('active');
      });
      
      document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
          navbarNav.classList.remove('active');
        });
      });
    }

    document.querySelector('form').addEventListener('submit', function(e) {
      const preco = document.querySelector('input[name="preco"]');
      const genero = document.querySelector('select[name="id_genero"]');
      
      if (parseFloat(preco.value) <= 0) {
        e.preventDefault();
        alert('O preço deve ser maior que zero.');
        preco.focus();
        return false;
      }
      
      if (genero.value === "") {
        e.preventDefault();
        alert('Por favor, selecione um gênero musical.');
        genero.focus();
        return false;
      }
    });
  </script>
</body>
</html>