<?php
function buscarComentarios($pdo, $receita_id) {
    $sql = "SELECT c.*, u.email as autor_email FROM comentarios c LEFT JOIN usuarios u ON c.usuario_id = u.id WHERE c.receita_id = ? ORDER BY c.data_criacao ASC"; 
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$receita_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function inserirComentario($pdo, $receita_id, $usuario_id, $texto) {
    $sql = "INSERT INTO comentarios (receita_id, usuario_id, texto) VALUES (?, ?, ?)";
    return $pdo->prepare($sql)->execute([$receita_id, $usuario_id, $texto]);
}

function deletarComentario($pdo, $comentario_id) {
    return $pdo->prepare("DELETE FROM comentarios WHERE id = ?")->execute([$comentario_id]);
}
?>