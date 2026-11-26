<?php
$pageTitle = $pageTitle ?? 'Caça Tesouro';
$active = $active ?? '';
$root = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') ? '../' : '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#b50909">
<title><?= e($pageTitle) ?> | Caça Tesouro</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $root ?>assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= $root ?>index.php"><img src="<?= $root ?>assets/logo.png" alt="Caça Tesouro"></a>
  <button class="menu-toggle" aria-label="Abrir menu" onclick="document.querySelector('.nav').classList.toggle('open')">☰</button>
  <nav class="nav">
    <a class="<?= $active==='inicio'?'active':'' ?>" href="<?= $root ?>index.php">Início</a>
    <?php if (admin()): ?>
      <a href="<?= $root ?>admin/painel.php">Painel</a>
      <span class="nav-user">Ahoy, Capitão!</span>
      <a class="nav-logout" href="<?= $root ?>sair.php">Sair</a>
    <?php elseif (jogador()): ?>
      <a class="<?= $active==='jogar'?'active':'' ?>" href="<?= $root ?>ilhas.php">Jogar</a>
      <a class="<?= $active==='ranking'?'active':'' ?>" href="<?= $root ?>ranking.php">Ranking</a>
      <span class="nav-user">Ahoy, <?= e($_SESSION['usuario']['apelido']) ?>!</span>
      <a class="nav-logout" href="<?= $root ?>sair.php">Sair</a>
    <?php else: ?>
      <a href="<?= $root ?>login.php">Entrar</a>
      <a class="nav-cta" href="<?= $root ?>cadastro.php">Criar conta</a>
      <a class="nav-admin" href="<?= $root ?>admin/login.php">Área do administrador</a>
    <?php endif; ?>
  </nav>
</header>
<main class="main">
