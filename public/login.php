<?php
// public/login.php
session_start();
require_once '../config/db.php';
require_once '../funcs/utils.php';

// Se já estiver logado, manda pra home
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php"); exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'];

    // Busca usuário pelo email
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica a senha (Hash)
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        // Sucesso: Cria a sessão
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_papel'] = $usuario['papel']; // 'admin' ou 'user'
        
        header("Location: index.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}

include '../components/header.php'; 
include '../components/navbar.php';
?>

<div class="container py-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0">Login</h3>
                        <a href="index.php" class="btn btn-outline-secondary btn-sm">Voltar</a>
                    </div>

                    <?php if($erro): ?>
                        <div class="alert alert-danger py-2 text-center shadow-sm">
                            ⚠️ <?= $erro ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">E-mail</label>
                            <input type="email" name="email" class="form-control" placeholder="seu@email.com" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Senha</label>
                            <input type="password" name="senha" class="form-control" placeholder="******" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">ENTRAR</button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="small text-muted mb-1">Ainda não tem conta?</p>
                        <a href="registrar.php" class="btn btn-outline-success btn-sm fw-bold">Criar Nova Conta</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>