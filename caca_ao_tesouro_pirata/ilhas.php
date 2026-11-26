<?php
require_once 'config.php'; exigir_jogador();
$ilhas=$pdo->query("SELECT * FROM jogos WHERE ativo=1 ORDER BY tamanho")->fetchAll();
$pageTitle='Escolha sua ilha'; $active='jogar'; require 'includes/header.php';
?>
<section class="page-intro"><span class="eyebrow">SEU MAPA DA AVENTURA</span><h1>Escolha uma ilha</h1><p>Cada clique é uma escavação. Encontre todos os tesouros antes que suas tentativas acabem! As casas vazias mostram a distância até o tesouro mais próximo.</p></section>
<section class="island-grid">
<?php foreach($ilhas as $i=>$ilha): ?>
<article class="island-card"><div class="island-visual island-<?= $i%3 ?>"><span class="wave">〰</span><div class="island-shape"><span>⚑</span></div><span class="wave wave2">〰</span></div><div class="island-info"><span class="island-tag">ILHA <?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span><h2><?= e($ilha['nome']) ?></h2><div class="island-facts"><span>▦ Mapa <?= (int)$ilha['tamanho'] ?> × <?= (int)$ilha['tamanho'] ?></span><span>💎 <?= (int)$ilha['tesouros'] ?> tesouro(s) escondido(s)</span><span>⛏ <?= (int)$ilha['escavacoes'] ?> escavações</span></div><a class="btn btn-primary" href="jogo.php?id=<?= (int)$ilha['id'] ?>">Zarpar! <span>➜</span></a></div></article>
<?php endforeach; ?>
</section>
<?php if(!$ilhas): ?><div class="empty-state">O capitão ainda está preparando as ilhas. Volte em breve!</div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
