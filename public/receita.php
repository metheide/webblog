<?php
require_once '../config/db.php';
require_once '../data/receita_dao.php';
require_once '../data/comentario_dao.php';
require_once '../data/favorito_dao.php';
require_once '../funcs/utils.php';

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
if (!$id) { header("Location: index.php"); exit; }
$is_admin = (isset($_SESSION['usuario_papel']) && $_SESSION['usuario_papel'] === 'admin');

// Salvar Comentário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentar'])) {
    if (!isset($_SESSION['usuario_id'])) die("Login necessário.");
    inserirComentario($pdo, $id, $_SESSION['usuario_id'], $_POST['texto']);
    $r = buscarReceitaPorId($pdo, $id);
    header("Location: receita/$id/" . gerarSlug($r['titulo'])); exit;
}
// Deletar Comentário
if (isset($_GET['del_comment'])) {
    $com_id = $_GET['del_comment'];
    $dono = $pdo->query("SELECT usuario_id FROM comentarios WHERE id = $com_id")->fetchColumn();
    $meu_id = $_SESSION['usuario_id'] ?? 0;
    if (($_SESSION['usuario_papel'] ?? '') === 'admin' || $meu_id == $dono) {
        deletarComentario($pdo, $com_id);
    }
    header("Location: receita.php?id=$id"); exit;
}

$receita = buscarReceitaPorId($pdo, $id);
if (!$receita) { die("Receita não encontrada."); }
$comentarios = buscarComentarios($pdo, $id);
$ja_curti = isset($_SESSION['usuario_id']) ? ehFavorito($pdo, $_SESSION['usuario_id'], $id) : false;
$total_favoritos = contarFavoritos($pdo, $id);

include '../components/header.php'; 
include '../components/navbar.php';
?>

<div class="container py-4">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-secondary">Home</a></li>
                <li class="breadcrumb-item active">Receita</li>
            </ol>
        </nav>
        <div class="mb-4">
        <button onclick="history.back()" class="btn btn-outline-secondary btn-sm fw-bold">
            ⬅ Voltar
        </button>
    </div>
        
        <h1 class="display-4 fw-bold mb-3 text-capitalize" style="font-family: 'Playfair Display', serif; color: var(--cor-secundaria);">
            <?= htmlspecialchars($receita['titulo']) ?>
        </h1>

        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <a href="favoritar.php?id=<?= $id ?>" 
                   class="btn <?= $ja_curti ? 'btn-warning text-white' : 'btn-outline-warning' ?> rounded-pill px-4">
                    <?= $ja_curti ? '⭐ Favorito' : '☆ Favoritar' ?> (<?= $total_favoritos ?>)
                </a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-warning rounded-pill px-4">
                    ⭐ Favoritar (<?= $total_favoritos ?>)
                </a>
            <?php endif; ?>

            <?php if($is_admin): ?>
                <a href="editar.php?id=<?= $id ?>" class="btn btn-dark btn-sm rounded-pill px-3 fw-bold">
                    ✏️ Editar Receita
                </a>
            <?php endif; ?>

            <?php 
                $link_atual = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                $titulo_encoded = urlencode($receita['titulo']);
                $link_encoded = urlencode($link_atual);
            ?>
            <a href="https://api.whatsapp.com/send?text=Veja essa receita de <?= $titulo_encoded ?>: <?= $link_encoded ?>" 
               target="_blank" class="btn btn-success btn-sm rounded-pill px-3">
               📱 WhatsApp
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $link_encoded ?>" 
               target="_blank" class="btn btn-primary btn-sm rounded-pill px-3">
               📘 Face
            </a>
            <button onclick="navigator.clipboard.writeText('<?= $link_atual ?>'); alert('Link copiado!');" 
                    class="btn btn-secondary btn-sm rounded-pill px-3">
               🔗 Copiar Link
            </button>
        </div>

        <p class="text-muted">📅 Publicado em: <?= date('d/m/Y', strtotime($receita['data_publicacao'])) ?></p>
    </div>

    
    <div class="row g-5">
        <div class="col-lg-5">
            <?php if($receita['imagem_url']): ?>
                <div class="shadow-sm rounded overflow-hidden mb-4">
                    <img src="<?= htmlspecialchars($receita['imagem_url']) ?>" class="w-100 object-fit-cover" style="height: 350px;">
                </div>
            <?php endif; ?>
            <div class="p-4 rounded-3 shadow-sm bg-white" style="border-left: 5px solid var(--cor-primaria);">
                <h3 class="h4 mb-4 fw-bold" style="color: var(--cor-primaria);">🛒 Ingredientes</h3>
                
                <?= formatarLista($receita['ingredientes'], 'ul') ?>
                
            </div>
            <div class="mt-3 text-center"><a href="historico.php?id=<?= $id ?>" class="text-muted small">Ver histórico</a></div>
        </div>

        <div class="col-lg-7">
           <div class="mb-5">
                <h3 class="h3 fw-bold mb-4 border-bottom pb-2" style="font-family: 'Playfair Display', serif; color: var(--cor-secundaria);">
                    🔥 Modo de Preparo
                </h3>
                
                <div class="p-4 bg-white rounded shadow-sm">
                    <?= formatarLista($receita['preparo'], 'ol') ?>
                </div>
            </div>

            <div class="bg-white p-4 rounded shadow-sm mt-5">
                <h4 class="mb-4">💬 Comentários (<?= count($comentarios) ?>)</h4>
                
                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <form method="POST" class="mb-4">
                        <textarea name="texto" class="form-control mb-2" rows="3" placeholder="O que você achou?" required></textarea>
                        <button type="submit" name="comentar" class="btn btn-primary btn-sm px-4">Enviar</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-light border text-center mb-4"><a href="login.php" class="fw-bold">Faça login</a> para comentar.</div>
                <?php endif; ?>

                <div class="vstack gap-3">
                    <?php if(count($comentarios) > 0): ?>
                        <?php foreach($comentarios as $c): ?>
                            <div class="d-flex gap-3 border-bottom pb-3">
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <?= strtoupper(substr($c['autor_email'], 0, 1)) ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold"><?= explode('@', $c['autor_email'])[0] ?></h6>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($c['data_criacao'])) ?></small>
                                    <p class="mb-1 small"><?= nl2br(htmlspecialchars($c['texto'])) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted bg-light rounded border border-dashed">
                            <div class="fs-1 mb-2">😶</div>
                            <p class="mb-0">Ninguém comentou ainda.</p>
                            <p class="small">Seja o primeiro a dar sua opinião!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../components/footer.php'; ?>