<?php
// components/header.php

// 1. PROTEÇÃO CONTRA ERRO FATAL
// Se por algum motivo o config falhou, definimos a BASE_URL aqui na força bruta.
if (!defined('BASE_URL')) {
    // Ajuste este link se sua pasta tiver outro nome
    define('BASE_URL', 'http://localhost/webblog/public/');
}

// 2. Lógica de Títulos e Imagens (Segura)
// Usamos o operador '??' (Null Coalescing) para evitar erro de "Undefined variable"
$titulo_pag = $receita['titulo'] ?? 'Chef PHP - Blog de Culinária';
$desc_pag   = isset($receita['ingredientes']) ? (function_exists('resumirTexto') ? resumirTexto($receita['ingredientes'], 150) : substr($receita['ingredientes'], 0, 150)) : 'Receitas incríveis.';
$img_pag    = isset($receita['imagem_url']) && !empty($receita['imagem_url']) ? BASE_URL . $receita['imagem_url'] : BASE_URL . 'assets/sem-foto.jpg';
$url_pag    = isset($receita['id']) ? BASE_URL . "receita/" . $receita['id'] : BASE_URL;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?= htmlspecialchars($titulo_pag) ?></title>
    
    <meta property="og:title" content="<?= htmlspecialchars($titulo_pag) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($desc_pag) ?>">
    <meta property="og:image" content="<?= $img_pag ?>">
    <meta property="og:url" content="<?= $url_pag ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="<?= BASE_URL ?>css/style.css" rel="stylesheet">
    
    <base href="<?= BASE_URL ?>">
</head>
<body class="bg-light d-flex flex-column min-vh-100">