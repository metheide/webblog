<?php
session_start();
require_once '../config/db.php';
require_once '../data/receita_dao.php';
require_once '../funcs/utils.php';

// 1. SEGURANÇA: Só Admin pode deletar
if (!isset($_SESSION['usuario_papel']) || $_SESSION['usuario_papel'] !== 'admin') {
    // Tenta expulsar curiosos
    header("Location: index.php?msg=erro");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if ($id) {
    // 2. BUSCA A RECEITA ANTES DE APAGAR (Para saber o nome da imagem)
    $receita = buscarReceitaPorId($pdo, $id);

    if ($receita) {
        
        // 3. FAXINA: Apaga o arquivo de imagem da pasta 'uploads'
        // Verifica se tem imagem e se é um arquivo local (não URL da internet)
        if (!empty($receita['imagem_url']) && strpos($receita['imagem_url'], 'uploads/') !== false) {
            $caminhoArquivo = '../public/' . $receita['imagem_url'];
            
            // Se o arquivo existe no disco, deleta (unlink)
            if (file_exists($caminhoArquivo)) {
                unlink($caminhoArquivo);
            }
        }

        // 4. APAGA DO BANCO (O DAO já deve cuidar do DELETE SQL)
        // Dica: Se seu banco não tiver CASCADE, os comentários podem travar isso.
        // O ideal é o DAO deletar comentários antes ou o banco estar configurado.
        if (deletarReceita($pdo, $id)) {
            header("Location: index.php?msg=deletado");
            exit;
        }
    }
}

// Se algo der errado
header("Location: index.php?msg=erro");
exit;