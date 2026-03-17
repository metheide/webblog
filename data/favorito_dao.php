<?php
function toggleFavorito($pdo, $usuario_id, $receita_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM favoritos WHERE usuario_id = ? AND receita_id = ?");
    $stmt->execute([$usuario_id, $receita_id]);
    if ($stmt->fetchColumn()) {
        $pdo->prepare("DELETE FROM favoritos WHERE usuario_id = ? AND receita_id = ?")->execute([$usuario_id, $receita_id]);
        return false;
    } else {
        $pdo->prepare("INSERT INTO favoritos (usuario_id, receita_id) VALUES (?, ?)")->execute([$usuario_id, $receita_id]);
        return true;
    }
}
function contarFavoritos($pdo, $receita_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM favoritos WHERE receita_id = ?");
    $stmt->execute([$receita_id]);
    return $stmt->fetchColumn();
}
function ehFavorito($pdo, $usuario_id, $receita_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM favoritos WHERE usuario_id = ? AND receita_id = ?");
    $stmt->execute([$usuario_id, $receita_id]);
    return $stmt->fetchColumn() > 0;
}
?>
