<?php
require_once 'config.php';

$pageTitle = 'A aventura começa aqui'; $active='inicio';
require 'includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">⚓ AVENTURA · MISTÉRIO · TESOUROS</span>
    <h1>O tesouro está<br><em>debaixo da areia!</em></h1>
    <p>Escolha sua ilha, siga as pistas e cave com estratégia. Cada escavação pode revelar uma fortuna… ou uma surpresa nada agradável!</p>
    <div class="hero-actions">
      <?php if (jogador()): ?><a class="btn btn-primary" href="ilhas.php">Partir para a aventura <span>➜</span></a><?php elseif (admin()): ?><a class="btn btn-primary" href="admin/painel.php">Abrir painel <span>➜</span></a><?php else: ?><a class="btn btn-primary" href="cadastro.php">Começar a jogar <span>➜</span></a><a class="btn btn-outline" href="login.php">Já tenho uma conta</a><?php endif; ?>
    </div>
    <div class="hero-stats"><div><b>3</b><small>ilhas misteriosas</small></div><div><b>300</b><small>pontos por tesouro</small></div><div><b>∞</b><small>aventuras</small></div></div>
  </div>
  <div class="hero-art"><div class="sunburst"></div><img src="assets/tubarao.png" alt="Tubarão pirata, mascote do jogo"><div class="treasure-sticker">TESOURO<br>À VISTA! ✦</div><div class="floating-coin">✦</div></div>
</section>
<section class="how-section">
  <div class="section-heading"><span class="eyebrow">SEU MAPA DA AVENTURA</span><h2>Como jogar?</h2><p>Três passos entre você e uma pilha de moedas.</p></div>
  <div class="steps">
    <article class="step-card"><span class="step-number">01</span><div class="step-icon">🏝️</div><h3>Escolha sua ilha</h3><p>Cada ilha tem um mapa, uma quantidade de tesouros e um número de escavações diferente.</p></article>
    <article class="step-card"><span class="step-number">02</span><div class="step-icon">⛏️</div><h3>Procure as pistas</h3><p>Cave os quadradinhos de areia. As cores mostram se você está perto ou longe do tesouro.</p></article>
    <article class="step-card"><span class="step-number">03</span><div class="step-icon">💎</div><h3>Encontre o tesouro</h3><p>Ganhe 300 pontos por tesouro e um bônus se encontrar todos antes de acabar suas escavações.</p></article>
  </div>
</section>
<section class="hint-banner"><img src="assets/tubarao.png" alt=""><div><span class="eyebrow">DICA DO CAPITÃO</span><h2>Olhos atentos, marujo!</h2><p>Vermelho é muito perto. Azul é longe. E cuidado com as armadilhas escondidas na areia…</p></div><a class="btn btn-dark" href="<?= jogador()?'ilhas.php':'cadastro.php' ?>">Vamos nessa!</a></section>
<?php require 'includes/footer.php'; ?>
