<?php
require_once '../includes/conexao.php';
require_once '../includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Discos Cadastrados - MusicStore</title>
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
        <h2 class="page-title">Discos Cadastrados</h2>
        <a href="criar_discos.php" class="btn-new">
          <i class="fas fa-plus"></i> Novo Disco
        </a>
      </div>
      
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Título</th>
              <th>Artista</th>
              <th>Gênero</th>
              <th>Preço</th>
              <th>Disponibilidade</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $mysqli->query("SELECT d.*, g.genero FROM discos d JOIN generos g ON d.id_genero = g.id");
            
            if($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['titulo']}</td>";
                echo "<td>{$row['artista']}</td>";
                echo "<td>{$row['genero']}</td>";
                echo "<td>R$ " . number_format($row['preco'], 2, ',', '.') . "</td>";
                echo "<td><span class='" . ($row['disponibilidade'] == 'Disponível' ? 'status-available' : 'status-unavailable') . "'>";
                echo "{$row['disponibilidade']}";
                echo "</span></td>";
                echo "<td>
                        <div class='action-buttons'>
                          <a href='editar_discos.php?id={$row['id']}' class='btn-action btn-edit'>
                            <i class='fas fa-edit'></i> Editar
                          </a>
                          <a href='excluir_discos.php?id={$row['id']}' class='btn-action btn-delete' 
                             onclick='return confirm(\"Tem certeza que deseja excluir este disco?\")'>
                            <i class='fas fa-trash-alt'></i> Excluir
                          </a>
                        </div>
                      </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='6'>
                      <div class='empty-state'>
                        <i class='fas fa-compact-disc'></i>
                        <h3>Nenhum disco cadastrado</h3>
                        <p>Comece adicionando seu primeiro disco!</p>
                      </div>
                    </td></tr>";
            }
            ?>
          </tbody>
        </table>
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