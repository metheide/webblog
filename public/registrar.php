<?php
// public/registrar.php
session_start();
require_once '../config/db.php';
require_once '../funcs/utils.php';

// Se já estiver logado, chuta pra home
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php"); exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'];
    $confirma = $_POST['confirma_senha'];

    if ($senha !== $confirma) {
        $erro = "As senhas não conferem!";
    } else {
        try {
            // Verifica se email já existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $erro = "Este e-mail já está cadastrado. Tente fazer login.";
            } else {
                // Cria o usuário (Hash na senha para segurança)
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $papel = 'user'; // Padrão é usuário comum

                $sql = "INSERT INTO usuarios (nome, email, senha, papel) VALUES (?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                
                // CORREÇÃO: Executa apenas UMA vez, direto na verificação do IF
                if ($stmt->execute([$nome, $email, $hash, $papel])) {
                    // Redireciona para o login com mensagem de sucesso
                    header("Location: login.php?msg=registrado");
                    exit;
                } else {
                    $erro = "Erro ao cadastrar. Tente novamente.";
                }
            }
        } catch (PDOException $e) {
            // Se algo de muito estranho acontecer no banco, o try-catch segura o erro fatal
            if ($e->errorInfo[1] == 1062) {
                $erro = "Este e-mail já está cadastrado. Tente fazer login.";
            } else {
                $erro = "Erro no sistema: " . $e->getMessage();
            }
        }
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
                        <h3 class="fw-bold mb-0">Crie sua Conta</h3>
                        <a href="index.php" class="btn btn-outline-secondary btn-sm">Voltar</a>
                    </div>

                    <?php if($erro): ?>
                        <div class="alert alert-danger py-2 text-center shadow-sm">⚠️ <?= $erro ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nome Completo</label>
                            <input type="text" name="nome" class="form-control" placeholder="Seu nome" 
                                   value="<?= isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '' ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">E-mail</label>
                            <input type="email" name="email" class="form-control" placeholder="seu@email.com" 
                                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Senha</label>
                            <input type="password" name="senha" class="form-control" placeholder="******" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Confirmar Senha</label>
                            <input type="password" name="confirma_senha" class="form-control" placeholder="******" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success fw-bold py-2 shadow-sm">CRIAR CONTA</button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="small text-muted mb-1">Já tem uma conta?</p>
                        <a href="login.php" class="fw-bold text-decoration-none">Fazer Login</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>