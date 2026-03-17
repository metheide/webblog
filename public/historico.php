<?php
// public/historico.php
require_once '../config/db.php';
require_once '../data/receita_dao.php';
require_once '../funcs/utils.php'; // Importante: Carrega a função formatarLista()

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$receita = buscarReceitaPorId($pdo, $id);

if (!$receita) {
    header("Location: index.php");
    exit;
}

$historico = buscarHistorico($pdo, $id);

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container py-4 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="receita/<?= $id ?>/<?= gerarSlug($receita['titulo']) ?>">Voltar para Receita</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Histórico</li>
                </ol>
            </nav>
            <h2 class="fw-bold">📜 Histórico de Edições: <span class="text-primary"><?= htmlspecialchars($receita['titulo']) ?></span></h2>
        </div>
    </div>

    <?php if (empty($historico)): ?>
        <div class="alert alert-info text-center shadow-sm">
            Nenhuma alteração antiga registrada para esta receita.
        </div>
    <?php else: ?>

        <div class="row">
            <?php foreach ($historico as $versao): ?>
                <div class="col-12 mb-5">
                    <div class="card shadow border-0">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                            <span class="fw-bold">📅 Versão de: <?= date('d/m/Y \à\s H:i', strtotime($versao['data_alteracao'])) ?></span>
                            <span class="badge bg-secondary">Antigo</span>
                        </div>
                        <div class="card-body p-4">
                            
                            <h4 class="card-title mb-4 fw-bold text-muted"><?= htmlspecialchars($versao['titulo']) ?></h4>
                            
                            <div class="row g-4">
                                <div class="col-md-5">
                                    <div class="p-3 bg-light rounded border h-100">
                                        <h6 class="fw-bold text-uppercase text-muted border-bottom pb-2 mb-3">🛒 Ingredientes Antigos</h6>
                                        <?= formatarLista($versao['ingredientes'], 'ul') ?>
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <div class="p-3 bg-light rounded border h-100">
                                        <h6 class="fw-bold text-uppercase text-muted border-bottom pb-2 mb-3">🔥 Preparo Antigo</h6>
                                        <?= formatarLista($versao['preparo'], 'ol') ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

<?php include '../components/footer.php'; ?>