<?php
// config/db.php

date_default_timezone_set('America/Sao_Paulo'); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- DEFINIÇÃO DA URL BASE (Aqui estava o problema) ---
// Se não estiver definida, definimos agora manualmente
if (!defined('BASE_URL')) {
    $protocolo = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $scriptName = dirname($_SERVER['SCRIPT_NAME']); 
    $path = rtrim(str_replace('\\', '/', $scriptName), '/');
    
    // Isso gera algo como: http://localhost/webblog/public/
    define('BASE_URL', $protocolo . '://' . $host . $path . '/');
}

// Conexão com Banco
$host_db = 'localhost';
$db      = 'blog_culinaria';
$user    = 'root';
$pass    = '';

try {
    $pdo = new PDO("mysql:host=$host_db;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco: " . $e->getMessage());
}
?>