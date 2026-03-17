<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm mb-4">
    <div class="container">
        
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
            <span style="font-size: 1.5rem;">👨‍🍳</span>
            <span>Chef PHP</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            
            <form class="d-flex mx-auto my-2 my-lg-0" action="index.php" method="GET" style="width: 100%; max-width: 400px;">
                <div class="input-group">
                    <input class="form-control border-0" type="search" name="busca" 
                           placeholder="Buscar receitas..." 
                           value="<?= isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : '' ?>">
                    <button class="btn btn-secondary" type="submit">🔍</button>
                </div>
            </form>

            <div class="d-flex align-items-center gap-3">
                
                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <div class="text-white text-end">
                        <small class="text-white-50 d-block" style="font-size: 0.75rem; line-height: 1;">Olá,</small>
                        <span class="fw-bold">
                            <?php 
                                $partesNome = explode(' ', $_SESSION['usuario_nome'] ?? 'Chef');
                                echo htmlspecialchars($partesNome[0]); 
                            ?>
                        </span>
                    </div>

                    <?php if(isset($_SESSION['usuario_papel']) && $_SESSION['usuario_papel'] === 'admin'): ?>
                        <a href="adicionar.php" class="btn btn-sm btn-success fw-bold text-nowrap">
                            + Receita
                        </a>
                    <?php endif; ?>
                   
                    <a href="perfil.php" class="btn btn-sm btn-outline-light">
                         Perfil
                    </a>

                    <a href="logout.php" class="btn btn-sm btn-danger">Sair</a>
                    
                <?php else: ?>
                    <span class="text-white-50 small me-2 d-none d-lg-inline">Olá, Visitante</span>
                    <a href="login.php" class="btn btn-sm btn-outline-light">Entrar</a>
                    <a href="registrar.php" class="btn btn-sm btn-light text-dark fw-bold">Criar Conta</a>
                <?php endif; ?>

            </div>

        </div>
    </div>
</nav>