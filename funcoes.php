<?php
function buscarTarefas(PDO $pdo, int $userId, ?string $status = null, ?string $termoBusca = null): array {
    $sql = "SELECT id, conteudo, status, created_at FROM tarefas WHERE user_id = :user_id";
    $params = ['user_id' => $userId];

    if ($status) {
        $sql .= " AND status = :status";
        $params['status'] = $status;
    }

    if ($termoBusca) {
        $sql .= " AND conteudo LIKE :termo";
        $params['termo'] = '%' . $termoBusca . '%'; 
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
function adicionarPosts(PDO $pdo, int $userId, string $conteudo): bool {
    $stmt = $pdo->prepare("INSERT INTO tarefas (user_id, conteudo) VALUES (:user_id, :conteudo)");
    return $stmt->execute(['user_id' => $userId, 'conteudo' => $conteudo]);
}
function marcarConcluidas(PDO $pdo, int $postId, int $userId): bool {
    $stmt = $pdo->prepare("UPDATE tarefas SET status = 'concluída' WHERE id = :id AND user_id = :user_id");
    return $stmt->execute(['id' => $postId, 'user_id' => $userId]);
}
function removerTarefas(PDO $pdo, int $postId, int $userId): bool {
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = :id AND user_id = :user_id");
    return $stmt->execute(['id' => $postId, 'user_id' => $userId]);
}
function editarTarefas(PDO $pdo, int $postId, int $userId, string $novoConteudo): bool {
    $stmt = $pdo->prepare("UPDATE tarefas SET conteudo = :conteudo WHERE id = :id AND user_id = :user_id");
    return $stmt->execute(['conteudo' => $novoConteudo, 'id' => $postId, 'user_id' => $userId]);
}
?>