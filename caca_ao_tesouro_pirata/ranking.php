<?php
require_once 'config.php'; exigir_jogador();
$top=$pdo->query("SELECT u.apelido, MAX(p.pontos) AS pontos, MAX(p.data_partida) AS data_partida FROM partidas p JOIN usuarios u ON u.id=p.usuario_id GROUP BY u.id,u.apelido ORDER BY pontos DESC,data_partida ASC LIMIT 10")->fetchAll();
$recent=$pdo->query("SELECT u.apelido,j.nome,p.pontos,p.data_partida FROM partidas p JOIN usuarios u ON u.id=p.usuario_id JOIN jogos j ON j.id=p.jogo_id ORDER BY p.data_partida DESC LIMIT 5")->fetchAll();
$pageTitle='Ranking'; $active='ranking'; require 'includes/header.php';
?>
<section class="page-intro"><span class="eyebrow">A FAMA DOS SETE MARES</span><h1>Ranking dos piratas</h1><p>Os marujos mais habilidosos já deixaram sua marca. Será que seu nome vai chegar ao topo?</p></section>
<div class="ranking-layout"><section class="table-card"><div class="table-heading"><span>🏆</span><div><h2>Os grandes capitães</h2><p>Melhor pontuação de cada jogador</p></div></div>
<?php if($top): ?><div class="table-scroll"><table><thead><tr><th>#</th><th>Pirata</th><th>Pontuação</th><th>Última aventura</th></tr></thead><tbody><?php foreach($top as $i=>$row): ?><tr><td><span class="rank-number rank-<?= $i+1 ?>"><?= $i+1 ?></span></td><td><b><?= e($row['apelido']) ?></b></td><td class="score"><?= number_format((int)$row['pontos'],0,',','.') ?> pts</td><td><?= date('d/m/Y',strtotime($row['data_partida'])) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="empty-state">Ainda não há partidas registradas. Seja o primeiro pirata do ranking!</div><?php endif; ?></section>
<aside class="recent-card"><span class="eyebrow">DIÁRIO DE BORDO</span><h2>Últimas partidas</h2><?php if($recent): foreach($recent as $r): ?><div class="recent-row"><span class="recent-icon">⚓</span><div><b><?= e($r['apelido']) ?></b><small><?= e($r['nome']) ?> · <?= date('d/m H:i',strtotime($r['data_partida'])) ?></small></div><strong><?= (int)$r['pontos'] ?> pts</strong></div><?php endforeach; else: ?><p class="muted">As aventuras concluídas aparecerão aqui.</p><?php endif; ?></aside></div>
<?php require 'includes/footer.php'; ?>
