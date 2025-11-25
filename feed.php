<?php
require_once 'db_config.php';
require_once 'funcoes.php';

ini_set('session.use_strict_mode', 1); 
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.gc_maxlifetime', 3600);

session_start(); 

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_username']) || !isset($_SESSION['user_email'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user_username'];
$email = $_SESSION['user_email'];
$name = $_SESSION['user_name'] ?? $username; 

$error_db = '';

try {
    // Ações (Concluir, Remover, Editar)
    if (isset($_POST['action']) && isset($_POST['post_id'])) {
        $postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
        $action = $_POST['action'];

        if ($postId !== false && $postId > 0) {
            if ($action === 'concluir') {
                marcarConcluidas($pdo, $postId, $user_id);
            } elseif ($action === 'remover') {
                removerTarefas($pdo, $postId, $user_id);
            } elseif ($action === 'editar' && isset($_POST['conteudo_editado'])) {
                $novoConteudo = filter_input(INPUT_POST, 'conteudo_editado', FILTER_SANITIZE_SPECIAL_CHARS);
                editarTarefas($pdo, $postId, $user_id, $novoConteudo);
            }
            header('Location: feed.php'); 
            exit;
        }
    }

    // Nova Tarefa
    if (isset($_POST['novoPost'])) {
        $novoTexto = filter_input(INPUT_POST, 'novoPost', FILTER_SANITIZE_SPECIAL_CHARS);
        adicionarPosts($pdo, $user_id, $novoTexto);
        header('Location: feed.php'); 
        exit;
    }

    // Busca
    $termoBusca = '';
    if (isset($_GET['busca'])) {
        $termoBusca = filter_input(INPUT_GET, 'busca', FILTER_SANITIZE_SPECIAL_CHARS);
    }

    $tarefasFiltradas = buscarTarefas($pdo, $user_id, null, $termoBusca);
    $tarefasPendentes = array_filter($tarefasFiltradas, fn($t) => $t['status'] === 'pendente');
    $tarefasConcluidas = array_filter($tarefasFiltradas, fn($t) => $t['status'] === 'concluída');

    $totalTarefas = count(buscarTarefas($pdo, $user_id));

} catch (PDOException $e) {
    $error_db = "Erro: " . $e->getMessage();
    $tarefasPendentes = [];
    $tarefasConcluidas = [];
    $totalTarefas = 0;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>TasksManager - Cabuloso</title>
  <link rel="icon" type="image/x-icon" href="favicon.svg">
  
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <link rel="stylesheet" href="feed.css"> 
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  
  <script>
    function toggleEdit(id) {
        const editContainer = document.getElementById('edit-container-' + id);
        if (editContainer) {
            editContainer.style.display = editContainer.style.display === 'none' ? 'block' : 'none';
        }
    }
  </script>
</head>

<body>

  <div class="lateral">
    <a href="feed.php" title="Início"><i class="fa-solid fa-house"></i></a>
    <a href="#" title="Buscar"><i class="fa-solid fa-magnifying-glass"></i></a>
    <a href="infos.php" title="Configurações"><i class="fa-solid fa-gear"></i></a>
    <a href="grafico.php" title="Estatísticas"><i class="fa-solid fa-chart-pie"></i></a>
    <a href="logout.php" title="Sair" style="margin-top: auto; margin-bottom: 20px;"><i class="fa-solid fa-right-from-bracket"></i></a>
  </div>

  <div class="main">
    
    <header class="header-top">
        <div class="header-logo">
            <i class="fa-solid fa-star"></i> 
            <span>Cruzeiro Tasks</span>
        </div>
        <div class="header-user">
            <div class="notification-badge">
                <i class="fa-regular fa-bell"></i>
            </div>
            <span>Olá, <strong><?php echo htmlspecialchars($username); ?></strong> 🦊</span>
        </div>
    </header>

    <div class="feed">

      <?php if (!empty($error_db)): ?>
          <p style="color:#ff8a8a; background:rgba(255,0,0,0.4); padding:10px; border-radius:8px; text-align:center; margin-bottom:15px;">
              ERRO: <?php echo $error_db; ?>
          </p>
      <?php endif; ?>

      <div class="perfil">
        <div class="infos">
          <img src="https://i.pinimg.com/474x/20/c4/2f/20c42f3ab15e81f2f8da8ac6339d506c.jpg" alt="Foto De Perfil">
          <div>
            <div class="nome"><?php echo htmlspecialchars($username); ?></div>
            <div style="font-size: 0.8rem; color: #666;">Sócio Torcedor</div>
          </div>
        </div>

        <div class="acoes botoes-perfil">
          <a href="infos.php" class="botao">Perfil</a>
          <a href="logout.php" class="botao" style="background-color: #e74c3c;">Sair</a>
        </div>
      </div> 
      
      <div class="post-box">
        <h3><i class="fa-solid fa-pen-to-square"></i> Nova Tarefa</h3>
        <form method="POST">
          <textarea name="novoPost" placeholder="Qual a missão de hoje, torcedor?" required></textarea>
          <button class="botao" type="submit">Adicionar Tarefa</button>
        </form>
      </div>

      <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">

      <div class="task-summary">
        <h3>📊 Resumo Geral</h3>
        <div>
            <strong>Total:</strong><br>
            <span style="font-size: 1.5em; color: #f1c40f;"><?php echo $totalTarefas; ?></span>
        </div>
        <div>
            <strong>Pendentes:</strong><br>
            <span style="font-size: 1.5em; color: #e74c3c;"><?php echo count($tarefasPendentes); ?></span>
        </div>
        <div>
            <strong>Concluídas:</strong><br>
            <span style="font-size: 1.5em; color: #2ecc71;"><?php echo count($tarefasConcluidas); ?></span>
        </div>
      </div>
      
      <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">

      <?php include 'grafico.php'; ?>

      <div class="search-box">
        <h3><i class="fa-solid fa-filter"></i> Filtrar Tarefas</h3>
        <form method="GET" action="feed.php" style="display: flex; align-items: center; flex-wrap: wrap;">
          <input type="text" name="busca" placeholder="Digite para buscar..." value="<?php echo htmlspecialchars($termoBusca); ?>" style="flex-grow: 1; margin-right: 10px;">
          <button class="botao" type="submit" style="margin-right: 5px;">Buscar</button>
          <?php if (!empty($termoBusca)): ?>
            <a href="feed.php" class="botao" style="background-color: rgba(255, 0, 0, 0.3); border: none; font-size: 12px; margin-top: 5px;">X</a>
          <?php endif; ?>
        </form>
      </div>

      <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">

      <h2 style="color: #fff;">
        📋 Pendentes 
        <?php if (!empty($termoBusca)) echo "(Filtro)"; else echo "(" . count($tarefasPendentes) . ")"; ?>
      </h2>
      
      <?php if (empty($tarefasPendentes)): ?>
        <div style="text-align: center; color: #ddd; padding: 20px; background: rgba(0,0,0,0.2); border-radius: 8px;">
          <i class="fa-regular fa-face-smile-beam" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
          <?php if (!empty($termoBusca)): ?>Nenhuma tarefa encontrada.<?php else: ?>Tudo limpo! Nenhuma pendência.<?php endif; ?>
        </div>
      <?php endif; ?>
      
      <?php foreach ($tarefasPendentes as $post): ?>
        <div class="post">
          <div class="post-header">
            <img src="https://i.pinimg.com/474x/20/c4/2f/20c42f3ab15e81f2f8da8ac6339d506c.jpg" alt="Usuário">
            <div>
              <div class="nome"><?php echo htmlspecialchars($username); ?></div>
              <div class="post-footer"><i class="fa-regular fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?></div>
            </div>
          </div>
          <div class="post-content"><?php echo htmlspecialchars($post['conteudo']); ?></div>
          
          <div class="post-footer">
            <form method="POST" style="display:inline;">
              <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
              <button class="botao" type="submit" name="action" value="concluir" title="Concluir"><i class="fa-solid fa-check"></i> Feito</button>
            </form>
            <button class="botao" onclick="toggleEdit(<?php echo $post['id']; ?>)" style="background-color: rgba(255, 255, 0, 0.3); border: none;" title="Editar"><i class="fa-solid fa-pen"></i></button>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
              <button class="botao" type="submit" name="action" value="remover" style="background-color: rgba(255, 0, 0, 0.3); border: none;" title="Excluir"><i class="fa-solid fa-trash"></i></button>
            </form>
          </div>
          
          <div id="edit-container-<?php echo $post['id']; ?>" class="edit-form-container" style="display: none;">
            <form method="POST">
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                <input type="hidden" name="action" value="editar">
                <textarea name="conteudo_editado" required><?php echo htmlspecialchars($post['conteudo']); ?></textarea>
                <button class="botao" type="submit">Salvar</button>
                <button class="botao" type="button" onclick="toggleEdit(<?php echo $post['id']; ?>)" style="background-color: #6c757d;">Cancelar</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>

      <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 30px 0;">
      
      <h2 style="color: #fff;">✅ Concluídas</h2>
      
      <?php foreach ($tarefasConcluidas as $post): ?>
        <div class="post task-concluida">
          <div class="post-content" style="color: #333;">
             <i class="fa-solid fa-check-double" style="color: var(--azul-royal);"></i> 
             <?php echo htmlspecialchars($post['conteudo']); ?>
          </div>
          <div class="post-footer" style="color: #666;">
            <form method="POST" style="display:inline;">
              <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
              <button class="botao" type="submit" name="action" value="remover" style="background-color: rgba(255, 0, 0, 0.3); border: none; padding: 5px 10px; font-size: 0.8rem;"><i class="fa-solid fa-trash"></i></button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>

    </div>

    <footer class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> TasksManager - Desenvolvido com <i class="fa-solid fa-heart"></i> e raça.</p>
    </footer>

  </div>
</body>
</html>