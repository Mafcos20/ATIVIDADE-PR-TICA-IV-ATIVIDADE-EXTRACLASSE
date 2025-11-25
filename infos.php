<?php
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.gc_maxlifetime', 3600);

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['user_username'] ?? '';
$email = $_SESSION['user_email'] ?? '';

$password_display = !empty($username) ? '********' : '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Dados do Perfil - Cruzeiro Tasks</title>
  
  <link rel="icon" type="image/x-icon" href="favicon.svg">
  
  <!-- Fontes e Ícones -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <link rel="stylesheet" href="infos.css">

</head>
<body>

  <!-- HEADER -->
  <header class="header-top">
    <div class="header-logo">
        <i class="fa-solid fa-star"></i> 
        <span>Cruzeiro Tasks</span>
    </div>
  </header>

  <div class="container">
    <h1><i class="fa-solid fa-id-card"></i> Informações</h1>
    
    <div class="info-group">
        <label><i class="fa-solid fa-user"></i> Usuário:</label>
        <div class="info-value"><?php echo htmlspecialchars($username); ?></div>
    </div>
    
    <div class="info-group">
        <label><i class="fa-solid fa-envelope"></i> Email:</label>
        <div class="info-value"><?php echo htmlspecialchars($email); ?></div>
    </div>
    
    <div class="info-group">
        <label><i class="fa-solid fa-lock"></i> Senha:</label>
        <div class="info-value"><?php echo $password_display; ?></div>
    </div>
    
    <a href="feed.php" style="text-decoration: none;">
        <button><i class="fa-solid fa-arrow-left"></i> Voltar ao Feed</button>
    </a>
  </div>

  <!-- FOOTER -->
  <footer class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> TasksManager - Desenvolvido com <i class="fa-solid fa-heart"></i> e raça.</p>
  </footer>

</body>
</html>