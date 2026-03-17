<?php
session_start();
require_once '../config/db.php';
require_once '../data/receita_dao.php';
require_once '../funcs/utils.php';

// Verifica Permissão (Só Admin acessa)
if (!isset($_SESSION['usuario_papel']) || $_SESSION['usuario_papel'] !== 'admin') {
    header("Location: index.php"); exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$receita = buscarReceitaPorId($pdo, $id);
$cats = buscarCategorias($pdo);

if (!$receita) { header("Location: index.php"); exit; }

// --- SALVAR EDIÇÃO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $ingredientes = $_POST['ingredientes'];
    $preparo = $_POST['preparo'];
    $categorias = $_POST['categorias'] ?? [];
    
    // Mantém a imagem antiga se não enviou nova
    $url_imagem = $receita['imagem_url'];
    
    // Se enviou arquivo novo
    if (isset($_FILES['imagem_arquivo']) && $_FILES['imagem_arquivo']['error'] === 0) {
        $url_imagem = uploadImagem($_FILES['imagem_arquivo']);
    } 
    // Se colou URL nova
    elseif (!empty($_POST['imagem_url'])) {
        $url_imagem = $_POST['imagem_url'];
    }

    // Atualiza no banco
    atualizarReceita($pdo, $id, $titulo, $ingredientes, $preparo, $url_imagem, $categorias, $receita['data_publicacao']);
    
    header("Location: index.php?msg=editado");
    exit;
}

include '../components/header.php'; 
include '../components/navbar.php';
?>

<div class="container py-4 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 fw-bold" style="font-family: 'Playfair Display', serif;">✏️ Editar Receita</h1>
        <div>
            <a href="receita/<?= $id ?>/<?= gerarSlug($receita['titulo']) ?>" class="btn btn-outline-primary btn-sm me-2">Ver Receita</a>
            <a href="index.php" class="btn btn-outline-secondary btn-sm">Cancelar</a>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 p-4">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Título da Receita</label>
                        <input type="text" name="titulo" class="form-control form-control-lg" 
                               value="<?= htmlspecialchars($receita['titulo']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Imagem de Capa</label>
                        
                        <?php if($receita['imagem_url']): ?>
                            <div class="mb-2 p-1 border rounded d-inline-block">
                                <img src="<?= htmlspecialchars($receita['imagem_url']) ?>" height="100" class="d-block">
                            </div>
                        <?php endif; ?>

                        <div class="p-3 bg-light rounded border">
                            <label class="small text-muted mb-1">Trocar Imagem (Arquivo):</label>
                            <input type="file" name="imagem_arquivo" class="form-control mb-2" accept="image/*">
                            
                            <label class="small text-muted mb-1">Ou Trocar URL:</label>
                            <input type="text" name="imagem_url" class="form-control form-control-sm" 
                                   placeholder="Cole a nova URL aqui..." value="<?= htmlspecialchars($receita['imagem_url']) ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">🛒 Ingredientes</label>
                        <textarea name="ingredientes" class="form-control" rows="8" required><?= htmlspecialchars($receita['ingredientes']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">🔥 Modo de Preparo</label>
                        <textarea name="preparo" class="form-control" rows="10" required><?= htmlspecialchars($receita['preparo']) ?></textarea>
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                
                <div class="sticky-top" style="top: 20px; z-index: 1;">
                    
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm">
                                💾 SALVAR ALTERAÇÕES
                            </button>
                        </div>
                    </div>