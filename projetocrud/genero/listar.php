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
  <title>Gêneros Musicais - MusicStore</title>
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
        <h2 class="page-title">Gêneros Musicais</h2>
        <a href="criar.php" class="btn-new">
          <i class="fas fa-plus"></i> Novo Gênero
        </a>
      </div>
      
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nome do Gênero</th>
              <th>Quantidade de Discos</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT g.*, 
                           COUNT(d.id) as total_discos 
                    FROM generos g 
                    LEFT JOIN discos d ON g.id = d.id_genero 
                    GROUP BY g.id 
                    ORDER BY g.genero ASC";
            
            $result = $mysqli->query($sql);
            
            if($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td><strong>{$row['genero']}</strong></td>";
                echo "<td>{$row['total_discos']} disco(s)</td>";
                echo "<td>
                        <div class='action-buttons'>
                          <a href='editar.php?id={$row['id']}' class='btn-action btn-edit'>
                            <i class='fas fa-edit'></i> Editar
                          </a>
                          <a href='excluir.php?id={$row['id']}' class='btn-action btn-delete' 
                             onclick='return confirm(\"Tem certeza que deseja excluir este gênero?\")'>
                            <i class='fas fa-trash-alt'></i> Excluir
                          </a>
                        </div>
                      </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='4'>
                      <div class='empty-state'>
                        <i class='fas fa-tags'></i>
                        <h3>Nenhum gênero cadastrado</h3>
                        <p>Comece adicionando seu primeiro gênero musical!</p>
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