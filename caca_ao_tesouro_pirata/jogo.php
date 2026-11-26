<?php
require_once 'config.php'; exigir_jogador();
$id=(int)($_GET['id']??0);
$q=$pdo->prepare('SELECT * FROM jogos WHERE id=? AND ativo=1'); $q->execute([$id]); $ilha=$q->fetch();
if(!$ilha){header('Location: ilhas.php');exit;}
$key='partida_'.$id; $flash='';
if(isset($_GET['nova'])) unset($_SESSION[$key]);
if(!isset($_SESSION[$key])){
    $n=(int)$ilha['tamanho']; $total=$n*$n;
    $tesouros=array_rand(array_fill(0,$total,1),(int)$ilha['tesouros']);
    if(!is_array($tesouros)) $tesouros=[$tesouros];
    $armadilhas=array_rand(array_fill(0,$total,1),max(1,(int)floor($total/45)));
    if(!is_array($armadilhas)) $armadilhas=[$armadilhas];
    while(count(array_intersect($tesouros,$armadilhas))>0){$armadilhas=array_rand(array_fill(0,$total,1),max(1,(int)floor($total/45)));if(!is_array($armadilhas))$armadilhas=[$armadilhas];}
    $_SESSION[$key]=['tesouros'=>$tesouros,'armadilhas'=>$armadilhas,'abertas'=>[],'restantes'=>(int)$ilha['escavacoes'],'pontos'=>0,'fim'=>false,'salva'=>false];
}
$p=&$_SESSION[$key];
if($_SERVER['REQUEST_METHOD']==='POST'){
    validar_csrf();
    $casa=(int)($_POST['casa']??-1); $total=(int)$ilha['tamanho']**2;
    if(!$p['fim'] && $casa>=0 && $casa<$total && !isset($p['abertas'][$casa]) && $p['restantes']>0){
        $p['restantes']--; $resultado='vazio'; $dist=999;
        if(in_array($casa,$p['tesouros'],true)){
            $resultado='tesouro'; $p['pontos']+=300;
        } elseif(in_array($casa,$p['armadilhas'],true)){
            $resultado='armadilha'; $p['restantes']=max(0,$p['restantes']-3);
        } else {
            $r=intdiv($casa,(int)$ilha['tamanho']); $col=$casa%(int)$ilha['tamanho'];
            foreach($p['tesouros'] as $t){$tr=intdiv($t,(int)$ilha['tamanho']);$tc=$t%(int)$ilha['tamanho'];$dist=min($dist,abs($r-$tr)+abs($col-$tc));}
            $resultado=$dist===1?'fervendo':($dist===2?'quente':($dist<=4?'morno':'frio'));
        }
        $p['abertas'][$casa]=$resultado;
        if(count(array_intersect($p['tesouros'],array_keys($p['abertas'])))===count($p['tesouros'])){
            $p['pontos']+=50*$p['restantes']; $p['fim']=true;
        }
        if($p['restantes']<=0) $p['fim']=true;
        if($p['fim'] && !$p['salva']){
            $q=$pdo->prepare('INSERT INTO partidas (usuario_id,jogo_id,pontos,tesouros_encontrados,escavacoes_restantes,data_partida) VALUES (?,?,?,?,?,NOW())');
            $q->execute([$_SESSION['usuario']['id'],$id,$p['pontos'],count(array_intersect($p['tesouros'],array_keys($p['abertas']))),$p['restantes']]);
            $p['salva']=true;
        }
    }
    header('Location: jogo.php?id='.$id); exit;
}
$achados=count(array_intersect($p['tesouros'],array_keys($p['abertas'])));
$pageTitle=$ilha['nome']; $active='jogar'; require 'includes/header.php';
?>
<div class="game-top"><a href="ilhas.php" class="back-link">← Voltar às ilhas</a><span class="eyebrow">EXPEDIÇÃO EM ANDAMENTO</span><h1><?= e($ilha['nome']) ?></h1><p>Escolha uma casa de areia para escavar. Use as cores como pistas!</p></div>
<section class="game-layout">
<div class="board-wrap"><div class="board" style="--size:<?= (int)$ilha['tamanho'] ?>">
<?php for($i=0;$i<(int)$ilha['tamanho']**2;$i++): $state=$p['abertas'][$i]??null; ?>
<?php if($state): ?><div class="tile opened <?= e($state) ?>">
<?php if($state==='tesouro'): ?>💰<?php elseif($state==='armadilha'): ?>💣<?php else: ?><span class="distance-dot"></span><?php endif; ?>
</div>
<?php elseif(!$p['fim'] && $p['restantes']>0): ?><form method="post" class="tile-form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="casa" value="<?= $i ?>"><button class="tile sand" aria-label="Escavar casa <?= $i+1 ?>" title="Escavar">✦</button></form>
<?php else: ?><div class="tile sand covered <?= ($p['fim'] && in_array($i,$p['tesouros'],true))?'revealed-treasure':'' ?>"><?= ($p['fim'] && in_array($i,$p['tesouros'],true))?'💰':'✦' ?></div><?php endif; ?>
<?php endfor; ?>
</div></div>
<aside class="game-panel"><?php if(!$p['fim']): ?><div class="mascot-small"><img src="assets/tubarao.png" alt="Tubarão pirata"></div><?php endif; ?>
<?php if($p['fim']): ?><?php if($achados===(int)$ilha['tesouros']): ?><div class="victory-message"><img src="assets/logo_vitoria.png" alt="Caça ao Tesouro Pirata"><h2>VOCÊ ENCONTROU TODOS OS TESOUROS!</h2><p>Capitão de respeito! A ilha foi conquistada e seu nome merece entrar para a lenda.</p><strong><?= (int)$p['pontos'] ?> pontos</strong></div><?php else: ?><div class="game-message warning"><b>FIM DA EXPEDIÇÃO!</b><span><?= $achados ?> de <?= (int)$ilha['tesouros'] ?> tesouro(s) encontrado(s). Os tesouros restantes foram revelados no tabuleiro para você conferir onde estavam.</span></div><?php endif; ?><?php else: ?><div class="game-message"><b>CAPITÃO DENTE-DE-OURO</b><span>As pistas estão escondidas. Boa escavação, marujo!</span></div><?php endif; ?>
<div class="stat-line"><span>Escavações restantes</span><b><?= (int)$p['restantes'] ?>/<?= (int)$ilha['escavacoes'] ?></b></div>
<div class="stat-line"><span>Tesouros</span><b><?= $achados ?>/<?= (int)$ilha['tesouros'] ?></b></div>
<div class="stat-line"><span>Pontos da partida</span><b><?= (int)$p['pontos'] ?></b></div>
<div class="legend"><div><i class="heat red"></i>Fervendo — distância 1</div><div><i class="heat orange"></i>Quente — distância 2</div><div><i class="heat yellow"></i>Morno — distância 3 ou 4</div><div><i class="heat blue"></i>Frio — distância 5 ou mais</div><div><i class="heat trap">✹</i>Armadilha — perde 3 escavações</div></div>
<p class="rules-note">💎 300 pontos por tesouro. Se encontrar todos, ganha +50 pontos por escavação que sobrar.</p>
<?php if($p['fim']): ?><a class="btn btn-primary full" href="jogo.php?id=<?= $id ?>&nova=1">Jogar novamente</a><a class="btn btn-outline full" href="ranking.php">Ver ranking</a><?php else: ?><a class="btn btn-dark full" href="jogo.php?id=<?= $id ?>&nova=1" onclick="return confirm('Deseja abandonar esta partida e começar outra?')">Abandonar partida</a><?php endif; ?>
</aside></section>
<?php require 'includes/footer.php'; ?>
