<?php
// data/usuario_dao.php

/**
 * Função para buscar um usuário pelo email.
 * Útil para saber se o email já existe ou para iniciar o login.
 * * @param PDO $pdo - A conexão com o banco de dados.
 * @param string $email - O email que queremos procurar.
 * @return mixed - Retorna os dados do usuário (array) ou false se não achar.
 */
function buscarUsuarioPorEmail($pdo, $email) {
    // PREPARE: Preparamos o SQL. O "?" é um placeholder (espaço reservado) para segurança.
    // Isso evita SQL Injection, onde hackers tentam burlar o login.
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    
    // EXECUTE: Trocamos o "?" pelo valor real da variável $email e rodamos.
    $stmt->execute([$email]);
    
    // FETCH: Pega o resultado. FETCH_ASSOC significa que queremos um array associativo
    // Exemplo: ['id' => 1, 'email' => 'joao@teste.com']
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Função para listar TODOS os usuários do sistema.
 * Usada na página de administração.
 */
function buscarTodosUsuarios($pdo) {
    // QUERY: Como não tem variáveis ("?"), podemos usar query direto em vez de prepare.
    $stmt = $pdo->query("SELECT * FROM usuarios");
    
    // FETCHALL: Pega TODAS as linhas encontradas de uma vez só (lista de usuários).
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Cria um novo usuário no banco de dados.
 * Automaticamente criptografa a senha antes de salvar.
 */
function criarUsuario($pdo, $email, $senha, $papel = 'user') {
    // PASSWORD_HASH: Nunca salvamos senha pura! Esta função transforma "123456"
    // em algo como "$2y$10$e4k5..." impossível de reverter.
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO usuarios (email, senha, papel) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    // Retorna true se inseriu com sucesso, ou false se deu erro.
    return $stmt->execute([$email, $hash, $papel]);
}

/**
 * Atualiza o papel (permissão) de um usuário.
 * Usado pelo Admin para promover alguém a Moderador ou Admin.
 */
function atualizarPapelUsuario($pdo, $id, $novoPapel) {
    $sql = "UPDATE usuarios SET papel = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$novoPapel, $id]);
}

/**
 * Função auxiliar que resume o processo de login.
 * Verifica se o usuário existe E se a senha bate com a criptografia.
 */
function verificarLogin($pdo, $email, $senha) {
    // Passo 1: Busca o usuário no banco
    $usuario = buscarUsuarioPorEmail($pdo, $email);
    
    // Passo 2: Se o usuário existe ($usuario) E a senha digitada bate com o hash salvo
    // password_verify compara a senha pura (digitada) com a criptografada (do banco)
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        return $usuario; // Login Sucesso: retorna os dados
    }
    
    return false; // Login Falhou
}
?>