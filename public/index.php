<?php
// Configurações e Erros
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/db.php';
require_once '../data/receita_dao.php';
require_once '../funcs/utils.php';

// --- CONFIGURAÇÃO DA PAGINAÇÃO ---
$pagina_atual = filter_input(INPUT_GET, 'pagina', FILTER_SANITIZE_NUMBER_INT);
$pagina_atual = $pagina_atual ? (int)$pagina_atual : 1; // Se não tiver página na URL, assume 1
$itens_por_pagina = 9; // Quantas receitas mostrar por vez
$offset = ($pagina_atual - 1) * $itens_por_pagina; // Cálculo do "pulo"

// Filtros da URL
$busca = filter_input(INPUT_GET, 'busca', FILTER_SANITIZE_SPECIAL_CHARS);
$filtro_cat = filter_input(INPUT_GET, 'cat', FILTER_SANITIZE_NUMBER_INT);
$ver_favoritos = isset($_GET['fav']) && $_GET['fav'] == '1';
$ver_populares = isset($_GET['top']) && $_GET['top'] == '1';

// Dados da Sessão
$usuario_id = $_SESSION['usuario_id'] ?? null;
$is_admin = (isset($_SESSION['usuario_papel']) && $_SESSION['usuario_papel'] === 'admin');
$filtro_fav_id = ($ver_favoritos && $usuario_id) ? $usuario_id : null;

// 1. Busca as receitas da página atual (com Limit e Offset)
$receitas = buscarTodasReceitas($pdo, $busca, $filtro_cat, $is_admin, $filtro_fav_id, $ver_populares, $itens_por_pagina, $offset);

// 2. Conta quantas receitas existem no total (para saber quantas páginas criar)
$total_receitas = contarTotalReceitas($pdo, $busca, $filtro_cat, $is_admin, $filtro_fav_id);
$total_paginas = ceil($total_receitas / $itens_por_pagina); // Arredonda para cima

$cats = buscarCategorias($pdo);

// Monta a Query String para os links da paginação (para não perder os filtros ao mudar de página)
$query_params = $_GET;
unset($query_params['pagina']); // Remove a página atual para substituir pela nova
$query_string = http_build_query($query_params);
$link_base = "index.php?" . ($query_string ? $query_string . "&" : "");

include '../components/header.php'; 
include '../components/navbar.php';
?>

<?php if(isset($_GET['msg'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<div class="container mb-5">
    
    <div class="d-flex justify-content-between mb-4 flex-wrap gap-2">
        <div class="d-flex gap-2 overflow-auto pb-2">
            
            <a href="index.php" 
               class="btn btn-<?= (!$filtro_cat && !$ver_favoritos && !$ver_populares) ? 'danger' : 'outline-danger' ?> rounded-pill">
               Tudo
            </a>

            <a href="index.php<?= $ver_populares ? '' : '?top=1' ?>" 
               class="btn btn-<?= $ver_populares ? 'danger' : 'outline-danger' ?> rounded-pill">
               🔥 Top
            </a>
            
            <?php foreach($cats as $c): ?>
                <?php 
                    $eh_essa_cat = ($filtro_cat == $c['id']);
                    // Lógica: Se já está ativo, link limpa. Se não, link ativa.
                    $link_cat = $eh_essa_cat ? 'index.php' : 'index.php?cat=' . $c['id'];
                ?>
                <a href="<?= $link_cat ?>" 
                   class="btn btn-<?= $eh_essa_cat ? 'danger' : 'outline-danger' ?> rounded-pill">
                   <?= htmlspecialchars($c['nome']) ?>
                </a>
            <?php endforeach; ?>
        </div>
        
        <?php if($usuario_id): ?>
            <a href="index.php<?= $ver_favoritos ? '' : '?fav=1' ?>" 
               class="btn btn-<?= $ver_favoritos ? 'warning' : 'outline-warning' ?>">
               ⭐ Meus Favoritos
            </a>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php if(count($receitas) > 0): ?>
            <?php foreach ($receitas as $item): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0">
                        <a href="receita/<?= $item['id'] ?>/<?= gerarSlug($item['titulo']) ?>">
                            <?php if(!empty($item['imagem_url'])): ?>
                                <img src="<?= htmlspecialchars($item['imagem_url']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">Sem Imagem</div>
                            <?php endif; ?>
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-capitalize">
                                <a href="receita/<?= $item['id'] ?>/<?= gerarSlug($item['titulo']) ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($item['titulo']) ?>
                                </a>
                            </h5>
                            <p class="card-text flex-grow-1 text-muted small">
                                <?= htmlspecialchars(resumirTexto($item['ingredientes'] ?? '')) ?>
                            </p>
                            <div class="mt-3 d-flex gap-2">
                                <a href="receita/<?= $item['id'] ?>/<?= gerarSlug($item['titulo']) ?>" class="btn btn-primary btn-sm flex-grow-1">Ver Receita</a>
                                <?php if($is_admin): ?>
                                    <a href="editar.php?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center mt-5"><p class="text-muted">Nenhuma receita encontrada.</p></div>
        <?php endif; ?>
    </div>

    <?php if ($total_paginas > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            
            <li class="page-item <?= ($pagina_atual <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $link_base ?>pagina=<?= $pagina_atual - 1 ?>">Anterior</a>
            </li>

            <?php for($i = 1; $i <= $total_paginas; $i++): ?>
                <li class="page-item <?= ($i == $pagina_atual) ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $link_base ?>pagina=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($pagina_atual >= $total_paginas) ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $link_base ?>pagina=<?= $pagina_atual + 1 ?>">Próximo</a>
            </li>
            
        </ul>
    </nav>
    <?php endif; ?>

</div>

<?php include '../components/footer.php'; ?>