<?php
require_once 'db_config.php';

ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.gc_maxlifetime', 3600);

session_start();

$error = '';

if (isset($_SESSION['user_id'])) {
    header('Location: feed.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Preencha todos os campos.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id']; 
                $_SESSION['user_username'] = $user['username'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['username']; 

                header('Location: feed.php');
                exit;
            } else {
                $error = "Email ou senha incorretos.";
            }
        } catch (PDOException $e) {
            $error = "Erro no sistema de login.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Cabuloso Centenario</title>
    <link rel="icon" type="image/x-icon" href="favicon.svg">
    
    <!-- Fontes e Ícones -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="index.css">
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
    <h1><i class="fa-solid fa-right-to-bracket"></i> Login</h1>
    
    <?php if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'sucesso'): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb; font-size: 0.9rem;">
            <i class="fa-solid fa-check-circle"></i> Cadastro realizado com sucesso!
        </div>
    <?php endif; ?>
    
    <?php if(!empty($error)): ?>
        <div class="error-message">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="seu@email.com" required>

        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" placeholder="Sua senha" required>

        <button type="submit">Entrar <i class="fa-solid fa-arrow-right"></i></button>
    </form>
    
    <p><a href="cadastro.php">Ainda não tem conta? Cadastre-se</a></p>
</div>

<!-- FOOTER -->
<footer class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> TasksManager - Desenvolvido com <i class="fa-solid fa-heart"></i> e raça.</p>
</footer>

</body>
</html>