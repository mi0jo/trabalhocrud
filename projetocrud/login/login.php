<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - MusicStore</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
              <link rel="stylesheet" href="../css/style.css">

</head>
<body>
  <div class="login-container">
    <div class="login-form-container">
      <div class="brand">
        <div class="logo-icon"><i class="fas fa-music"></i></div>
        <h1>MusicStore</h1>
      </div>
      
      <div class="welcome-message">
        <h2>Bem-vindo de volta!</h2>
        <p>Faça login para acessar o sistema</p>
      </div>
      
      <?php if (isset($_GET['status']) && $_GET['status'] === 'erro'): ?>
        <div class="alert alert-error">
          <i class="fas fa-exclamation-circle"></i>
          Usuário ou senha inválidos!
        </div>
      <?php endif; ?>
      
      <form class="login-form" action="../login/autenticar.php" method="POST">
        <div class="form-group">
          <label for="usuario" class="form-label">
            <i class="fas fa-envelope"></i> Email
          </label>
          <input type="email" name="usuario" id="usuario" class="form-input" required placeholder="Digite seu e-mail">
        </div>

        <div class="form-group">
          <label for="senha" class="form-label">
            <i class="fas fa-lock"></i> Senha
          </label>
          <input type="password" name="senha" id="senha" class="form-input" required placeholder="Digite sua senha">
        </div>

        <button type="submit" name="login" class="btn btn-primary">
          <i class="fas fa-sign-in-alt"></i> Entrar
        </button>
      </form>
      
      
    </div>
    
    <div class="login-decoration">
      <div class="decoration-item">
        <i class="fas fa-compact-disc"></i>
      </div>
      <div class="decoration-item">
        <i class="fas fa-headphones"></i>
      </div>
      
      <div class="decoration-content">
        <h2>Sistema de Gerenciamento</h2>
        <p>Controle seu catálogo de discos e muito mais</p>
      </div>
    </div>
  </div>

  <script>
    // Remover a mensagem de erro ao começar a digitar
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
      input.addEventListener('input', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
          alert.style.display = 'none';
        }
      });
    });
  </script>
</body>
</html>