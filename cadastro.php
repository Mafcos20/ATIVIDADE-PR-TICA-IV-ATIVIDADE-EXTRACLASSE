<?php
require_once 'db_config.php';

ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.gc_maxlifetime', 3600);

session_start();

$error = '';

$username_input = $_POST['username'] ?? ''; 
$email_input = $_POST['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name_raw           = $_POST['username'] ?? ''; 
    $email_raw          = $_POST['email'] ?? '';
    $password           = $_POST['password'] ?? '';
    $password_confirm   = $_POST['password_confirm'] ?? '';
    $username = trim(strip_tags($name_raw)); 
    $email    = filter_var(trim($email_raw), FILTER_SANITIZE_EMAIL);

    if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = "Preencha todos os campos obrigatórios.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email inválido.";
    }
    elseif ($password !== $password_confirm) {
        $error = "As senhas não conferem.";
    }
    elseif (strlen($password) < 6) {
        $error = "A senha deve ter pelo menos 6 caracteres.";
    }
    elseif (!preg_match('/[A-Z]/', $password)) {
        $error = "A senha deve ter pelo menos uma letra maiúscula.";
    }
    elseif (!preg_match('/[0-9]/', $password)) {
        $error = "A senha deve ter pelo menos um número.";
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE username = :username OR email = :email");
            $stmt->execute(['username' => $username, 'email' => $email]);
            
            if ($stmt->fetchColumn() > 0) {
                $error = "Este nome de usuário ou email já está em uso.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (username, email, password_hash) VALUES (:username, :email, :password_hash)");
                $stmt->execute([
                    'username' => $username,
                    'email'    => $email,
                    'password_hash' => $hashedPassword
                ]);
                header('Location: index.php?cadastro=sucesso');
                exit;
            }
        } catch (PDOException $e) {
            $error = "Erro no sistema: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Cruzeiro Tasks</title>
    <!-- Fontes e Ícones -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="cadastro.css"> 
    
    <style>
        /* Ajustes específicos para incluir Header/Footer na tela de Login/Cadastro */
        body {
            flex-direction: column; /* Garante que Header, Form e Footer fiquem um embaixo do outro */
            gap: 20px;
        }

        /* Estilo do Header (Cópia adaptada do Feed) */
        .header-top {
            background-color: #FFFFFF;
            padding: 15px 25px;
            border-radius: 12px;
            width: 100%;
            max-width: 450px; /* Mesma largura do card de cadastro */
            display: flex;
            justify-content: center; /* Logo centralizado */
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-bottom: 4px solid #00448E; /* Azul Royal */
        }

        .header-logo {
            font-size: 1.3rem;
            font-weight: 700;
            color: #00448E;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Estilo do Footer */
        .footer-bottom {
            margin-top: 20px;
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
        }
        
        .footer-bottom i {
            color: #e74c3c;
        }
    </style>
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
    <h1><i class="fa-solid fa-user-plus"></i> Cadastro</h1>

    <?php if(!empty($error)): ?>
        <div class="error-message">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="cadastro.php">

        <label for="username">Nome de usuário:</label>
        <input type="text" id="username" name="username" placeholder="Seu Nome" value="<?php echo htmlspecialchars($username_input); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="exemplo@email.com" value="<?php echo htmlspecialchars($email_input); ?>" required>

        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres, 1 maiúscula, 1 número" required>

        <label for="password_confirm">Confirmar Senha:</label>
        <input type="password" id="password_confirm" name="password_confirm" placeholder="Repita sua senha" required>

        <button type="submit">Cadastrar <i class="fa-solid fa-arrow-right"></i></button>
    </form>
    
    <p><a href="index.php">Já tem uma conta? Voltar ao login</a></p>
</div>

<!-- FOOTER -->
<footer class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> TasksManager - Desenvolvido com <i class="fa-solid fa-heart"></i> e raça.</p>
</footer>

</body>
</html>