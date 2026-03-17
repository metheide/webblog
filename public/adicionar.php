<?php
session_start();
require_once '../config/db.php';
require_once '../data/receita_dao.php';
require_once '../funcs/utils.php';

// Verifica se está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php"); exit;
}

$cats = buscarCategorias($pdo);

// --- SALVAR NOVA RECEITA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $ingredientes = $_POST['ingredientes'];
    $preparo = $_POST['preparo'];
    $categorias = $_POST['categorias'] ?? [];
    
    // Upload de Imagem
    $url_imagem = null;
    if (isset($_FILES['imagem_arquivo']) && $_FILES['imagem_arquivo']['error'] === 0) {
        $url_imagem = uploadImagem($_FILES['imagem_arquivo']);
    } elseif (!empty($_POST['imagem_url'])) {
        $url_imagem = $_POST['imagem_url'];
    }

    // Insere no banco
    $id = inserirReceita($pdo, $titulo, $ingredientes, $preparo, $url_imagem, $categorias);
    
    // Redireciona com mensagem de sucesso
    header("Location: index.php?msg=criado");
    exit;
}

include '../components/header.php'; 
include '../components/navbar.php';
?>

<div class="container py-4 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 fw-bold" style="font-family: 'Playfair Display', serif;">Nova Receita</h1>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">Cancelar</a>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 p-4">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Título da Receita</label>
                        <input type="text" name="titulo" class="form-control form-control-lg" placeholder="Ex: Bolo de Cenoura da Vovó" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Imagem de Capa</label>
                        <div class="p-3 bg-light rounded border">
                            <input type="file" name="imagem_arquivo" class="form-control mb-2" accept="image/*">
                            <input type="text" name="imagem_url" class="form-control form-control-sm" placeholder="Ou cole a URL de uma imagem da internet...">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">🛒 Ingredientes</label>
                        <textarea name="ingredientes" class="form-control" rows="6" placeholder="Liste um ingrediente por linha..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">🔥 Modo de Preparo</label>
                        <textarea name="preparo" class="form-control" rows="8" placeholder="Descreva o passo a passo..." required></textarea>
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                
                <div class="sticky-top" style="top: 20px; z-index: 1;">
                    
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <button type="submit" class="btn btn-success w-100 py-3 fw-bold shadow-sm">
                                ✅ PUBLICAR RECEITA
                            </button>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white fw-bold py-3">Categorias</div>
                        <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                            <div class="d-flex flex-column gap-2">
                                <?php foreach($cats as $c): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="categorias[]" value="<?= $c['id'] ?>" id="cat<?= $c['id'] ?>">
                                        <label class="form-check-label" for="cat<?= $c['id'] ?>"><?= $c['nome'] ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </form>
</div>

<?php include '../components/footer.php'; ?>