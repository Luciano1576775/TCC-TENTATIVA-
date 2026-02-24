<?php
session_start();
if(!isset($_SESSION['admin'])){
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Admin - Imobiliária Fayzer</title>
<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
<div class="admin-container">

<aside class="sidebar">
<h2>Fayzer Admin</h2>
<nav>
<a href="dashboard.php">📊 Dashboard</a>
<a href="imoveis.php">🏠 Imóveis</a>
<a href="cadastrar.php">➕ Cadastrar</a>
<a href="usuarios.php">👥 Usuários</a>
<a href="relatorios.php">📄 Relatórios</a>
<a href="logout.php">🚪 Sair</a>
</nav>
</aside>

<main class="content">
<header class="topbar">
<h1>Painel Administrativo</h1>
</header>

<section class="main-content">