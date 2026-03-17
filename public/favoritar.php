<?php
session_start(); require_once '../config/db.php'; require_once '../data/favorito_dao.php'; require_once '../data/receita_dao.php'; require_once '../funcs/utils.php';
if (isset($_SESSION['usuario_id']) && $_GET['id']) toggleFavorito($pdo, $_SESSION['usuario_id'], $_GET['id']);
$r = buscarReceitaPorId($pdo, $_GET['id']);
header("Location: receita/" . $_GET['id'] . "/" . gerarSlug($r['titulo']));
?>