<?php
// data/receita_dao.php

/**
 * Busca receitas com Paginação (LIMIT/OFFSET)
 */
function buscarTodasReceitas($pdo, $busca = null, $categoria_id = null, $is_admin = false, $apenas_favoritos_user_id = null, $ordenar_por_likes = false, $limit = 6, $offset = 0) {
    
    // SQL Base
    $sql = "SELECT r.*, 
            (SELECT COUNT(*) FROM favoritos f WHERE f.receita_id = r.id) as total_likes 
            FROM receitas r ";
    
    $params = [];
    
    // JOINs
    if ($categoria_id) {
        $sql .= " JOIN receita_categorias rc ON r.id = rc.receita_id ";
    }
    if ($apenas_favoritos_user_id) {
        $sql .= " JOIN favoritos f2 ON r.id = f2.receita_id ";
    }

    $sql .= " WHERE 1=1 ";

    // Filtros
    if ($categoria_id) {
        $sql .= " AND rc.categoria_id = ? ";
        $params[] = $categoria_id;
    }
    if ($apenas_favoritos_user_id) {
        $sql .= " AND f2.usuario_id = ? ";
        $params[] = $apenas_favoritos_user_id;
    }
    if ($busca) {
        $sql .= " AND r.titulo LIKE ? ";
        $params[] = '%' . $busca . '%';
    }
    
    // Filtro de Data (Agendamento)
    if (!$is_admin) {
        $sql .= " AND (r.data_publicacao <= NOW() OR r.data_publicacao IS NULL) ";
    }

    // Ordenação
    if ($ordenar_por_likes) {
        $sql .= " ORDER BY total_likes DESC, r.data_criacao DESC";
    } else {
        $sql .= " ORDER BY COALESCE(r.data_publicacao, r.data_criacao) DESC";
    }

    // --- PAGINAÇÃO (O SEGREDO ESTÁ AQUI) ---
    // LIMIT: Quantos itens trazer
    // OFFSET: Quantos itens pular (ex: pág 2 pula os primeiros 6)
    $sql .= " LIMIT $limit OFFSET $offset "; 
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Conta quantas receitas existem (para calcular número de páginas)
 * Tem que ter a MESMA lógica de filtros da busca principal.
 */
function contarTotalReceitas($pdo, $busca = null, $categoria_id = null, $is_admin = false, $apenas_favoritos_user_id = null) {
    
    $sql = "SELECT COUNT(DISTINCT r.id) FROM receitas r ";
    $params = [];

    if ($categoria_id) {
        $sql .= " JOIN receita_categorias rc ON r.id = rc.receita_id ";
    }
    if ($apenas_favoritos_user_id) {
        $sql .= " JOIN favoritos f2 ON r.id = f2.receita_id ";
    }

    $sql .= " WHERE 1=1 ";

    if ($categoria_id) {
        $sql .= " AND rc.categoria_id = ? ";
        $params[] = $categoria_id;
    }
    if ($apenas_favoritos_user_id) {
        $sql .= " AND f2.usuario_id = ? ";
        $params[] = $apenas_favoritos_user_id;
    }
    if ($busca) {
        $sql .= " AND r.titulo LIKE ? ";
        $params[] = '%' . $busca . '%';
    }
    if (!$is_admin) {
        $sql .= " AND (r.data_publicacao <= NOW() OR r.data_publicacao IS NULL) ";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

// --- OUTRAS FUNÇÕES (MANTIDAS IGUAIS) ---

function buscarReceitaPorId($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM receitas WHERE id = ?");
    $stmt->execute([$id]);
    $receita = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($receita) {
        $stmt_cat = $pdo->prepare("SELECT categoria_id FROM receita_categorias WHERE receita_id = ?");
        $stmt_cat->execute([$id]);
        $receita['categorias_ids'] = $stmt_cat->fetchAll(PDO::FETCH_COLUMN);
    }
    return $receita;
}

function buscarCategorias($pdo) {
    return $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
}

function uploadImagem($arquivo) {
    if (!isset($arquivo) || $arquivo['error'] != UPLOAD_ERR_OK) return null;
    $pastaDestino = '../public/uploads/';
    if (!is_dir($pastaDestino)) mkdir($pastaDestino, 0777, true);
    $nomeArquivo = uniqid() . '_' . basename($arquivo['name']);
    if (move_uploaded_file($arquivo['tmp_name'], $pastaDestino . $nomeArquivo)) {
        return 'uploads/' . $nomeArquivo;
    }
    return null;
}

function inserirReceita($pdo, $titulo, $ingredientes, $preparo, $imagem, $categorias = [], $data_pub = null) {
    if(!$data_pub) $data_pub = date('Y-m-d H:i:s');
    $sql = "INSERT INTO receitas (titulo, ingredientes, preparo, imagem_url, data_publicacao) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $ingredientes, $preparo, $imagem, $data_pub]);
    $id_receita = $pdo->lastInsertId();
    if (!empty($categorias)) {
        $sql_cat = "INSERT INTO receita_categorias (receita_id, categoria_id) VALUES (?, ?)";
        $stmt_cat = $pdo->prepare($sql_cat);
        foreach ($categorias as $cat_id) $stmt_cat->execute([$id_receita, $cat_id]);
    }
    return $id_receita;
}

function atualizarReceita($pdo, $id, $titulo, $ingredientes, $preparo, $imagem, $categorias = [], $data_pub = null) {
    if(!$data_pub) $data_pub = date('Y-m-d H:i:s');
    $sql_hist = "INSERT INTO historico_posts (receita_id, titulo, ingredientes, preparo) SELECT id, titulo, ingredientes, preparo FROM receitas WHERE id = ?";
    $pdo->prepare($sql_hist)->execute([$id]);
    $sql = "UPDATE receitas SET titulo=?, ingredientes=?, preparo=?, imagem_url=?, data_publicacao=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $ingredientes, $preparo, $imagem, $data_pub, $id]);
    $pdo->prepare("DELETE FROM receita_categorias WHERE receita_id = ?")->execute([$id]);
    if (!empty($categorias)) {
        $sql_cat = "INSERT INTO receita_categorias (receita_id, categoria_id) VALUES (?, ?)";
        $stmt_cat = $pdo->prepare($sql_cat);
        foreach ($categorias as $cat_id) $stmt_cat->execute([$id, $cat_id]);
    }
    return true;
}

function deletarReceita($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM receitas WHERE id = ?");
    return $stmt->execute([$id]);
}

function buscarHistorico($pdo, $receita_id) {
    $stmt = $pdo->prepare("SELECT * FROM historico_posts WHERE receita_id = ? ORDER BY data_alteracao DESC");
    $stmt->execute([$receita_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>