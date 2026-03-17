<?php
session_start();
require_once '../config/db.php';
require_once '../funcs/utils.php';

// Verifica se está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php"); exit;
}

$id_usuario = $_SESSION['usuario_id'];
$msg = "";
$erro = "";

// --- PROCESSAR ATUALIZAÇÃO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $nova_senha = $_POST['senha'];
    
    // Verifica se email já existe (mas ignora se for o email do próprio usuário)
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $stmt->execute([$email, $id_usuario]);
    
    if ($stmt->rowCount() > 0) {
        $erro = "Este e-mail já está em uso por outra pessoa.";
    } else {
        // Monta a query dinâmica (muda senha só se o usuário preencheu)
        if (!empty($nova_senha)) {
            $hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?";
            $params = [$nome, $email, $hash, $id_usuario];
        } else {
            $sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
            $params = [$nome, $email, $id_usuario];
        }
        
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            // Atualiza a sessão com o novo nome
            $_SESSION['usuario_nome'] = $nome;
            $msg = "Perfil atualizado com sucesso!";
        } else {
            $erro = "Erro ao atualizar.";
        }
    }
}

// Busca dados atuais do usuário para preencher o formulário
$stmt = $pdo->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
$stmt->execute([$id_usuario]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

include '../components/header.php'; 
include '../components/navbar.php';
?>

<div class="container py-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0">👤 Meu Perfil</h3>
                        <a href="index.php" class="btn btn-outline-secondary btn-sm">Voltar</a>
                    </div>

                    <?php if($msg): ?>
                        <div class="alert alert-success py-2 text-center shadow-sm">✅ <?= $msg ?></div>
                    <?php endif; ?>
                    
                    <?php if($erro): ?>
                        <div class="alert alert-danger py-2 text-center shadow-sm">⚠️ <?= $erro ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nome Completo</label>
                            <input type="text" name="nome" class="form-control" 
                                   value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">E-mail</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= htmlspecialchars($usuario['email']) ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Nova Senha</label>
                            <input type="password" name="senha" class="form-control" 
                                   placeholder="Deixe em branco para manter a atual">
                            <div class="form-text text-muted small">Só preencha se quiser alterar sua senha.</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">
                                💾 SALVAR ALTERAÇÕES
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>