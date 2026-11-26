<?php
require_once '../config.php'; exigir_admin();
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    validar_csrf();$acao=$_POST['acao']??'';
    if($acao==='salvar'){
        $id=(int)($_POST['id']??0);$nome=trim($_POST['nome']??'');$desc=trim($_POST['descricao']??'');
        $t=max(4,min(12,(int)($_POST['tamanho']??6)));$tes=max(1,min(10,(int)($_POST['tesouros']??2)));$esc=max(1,min(60,(int)($_POST['escavacoes']??14)));$ativo=isset($_POST['ativo'])?1:0;
        if($nome!==''){
            if($id){$q=$pdo->prepare('UPDATE jogos SET nome=?,descricao=?,tamanho=?,tesouros=?,escavacoes=?,ativo=? WHERE id=?');$q->execute([$nome,$desc,$t,$tes,$esc,$ativo,$id]);}
            else{$q=$pdo->prepare('INSERT INTO jogos(nome,descricao,tamanho,tesouros,escavacoes,ativo) VALUES(?,?,?,?,?,?)');$q->execute([$nome,$desc,$t,$tes,$esc,$ativo]);}
            $msg='Ilha salva com sucesso.';
        }
    } elseif($acao==='excluir'){
        $id=(int)$_POST['id'];$q=$pdo->prepare('DELETE FROM jogos WHERE id=?');$q->execute([$id]);$msg='Ilha excluída.';
    }
}
$editar=null;if(isset($_GET['editar'])){$q=$pdo->prepare('SELECT * FROM jogos WHERE id=?');$q->execute([(int)$_GET['editar']]);$editar=$q->fetch();}
$ilhas=$pdo->query('SELECT * FROM jogos ORDER BY id')->fetchAll();
$pageTitle='Administração';require '../includes/header.php';
?>
<section class="page-intro"><span class="eyebrow">QUARTEL-GENERAL</span><h1>Painel de administração</h1><p>Gerencie o conteúdo das ilhas e mantenha a aventura pronta para os jogadores.</p></section>
<?php if($msg): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>
<div class="admin-grid"><section class="form-card admin-form"><span class="eyebrow"><?= $editar?'EDITAR ILHA':'NOVO CONTEÚDO' ?></span><h2><?= $editar?'Editar ilha':'Cadastrar uma ilha' ?></h2><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="acao" value="salvar"><input type="hidden" name="id" value="<?= (int)($editar['id']??0) ?>">
<label>Nome da ilha<input name="nome" required maxlength="100" value="<?= e($editar['nome']??'') ?>"></label><label>Descrição<textarea name="descricao" rows="3"><?= e($editar['descricao']??'') ?></textarea></label><div class="form-row"><label>Tamanho do mapa<input type="number" name="tamanho" min="4" max="12" value="<?= (int)($editar['tamanho']??6) ?>"></label><label>Tesouros<input type="number" name="tesouros" min="1" max="10" value="<?= (int)($editar['tesouros']??2) ?>"></label></div><label>Quantidade de escavações<input type="number" name="escavacoes" min="1" max="60" value="<?= (int)($editar['escavacoes']??14) ?>"></label><label class="check-label"><input type="checkbox" name="ativo" <?= !isset($editar['ativo'])||$editar['ativo']?'checked':'' ?>> Ilha disponível para os jogadores</label><button class="btn btn-primary full">Salvar ilha</button><?php if($editar): ?><a class="btn btn-outline full" href="painel.php">Cancelar edição</a><?php endif; ?></form></section>
<section class="table-card"><div class="table-heading"><span>🏝️</span><div><h2>Ilhas cadastradas</h2><p>Edite, publique ou remova conteúdos.</p></div></div><?php foreach($ilhas as $ilha): ?><div class="manage-row"><div><b><?= e($ilha['nome']) ?></b><small><?= (int)$ilha['tamanho'] ?> × <?= (int)$ilha['tamanho'] ?> · <?= (int)$ilha['tesouros'] ?> tesouro(s) · <?= (int)$ilha['escavacoes'] ?> escavações · <?= $ilha['ativo']?'Ativa':'Oculta' ?></small></div><div class="manage-actions"><a class="mini-btn" href="painel.php?editar=<?= (int)$ilha['id'] ?>">Editar</a><form method="post" onsubmit="return confirm('Excluir esta ilha? As partidas vinculadas também serão removidas.')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$ilha['id'] ?>"><button class="mini-btn danger">Excluir</button></form></div></div><?php endforeach; ?></section></div>
<?php require '../includes/footer.php'; ?>
