<?php
require_once '../config.php';
if(admin()){header('Location: painel.php');exit;}
$erro='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    validar_csrf();
    $email=mb_strtolower(trim($_POST['email']??''));$senha=$_POST['senha']??'';
    $q=$pdo->prepare("SELECT id,nome,apelido,email,senha,perfil FROM usuarios WHERE email=? AND perfil='admin'");$q->execute([$email]);$u=$q->fetch();
    if($u && password_verify($senha,$u['senha'])){session_regenerate_id(true);unset($u['senha']);$_SESSION['usuario']=$u;header('Location: painel.php');exit;}
    $erro='Credenciais de administrador inválidas.';
}
$pageTitle='Acesso administrativo';require '../includes/header.php';
?>
<section class="admin-login"><div class="admin-lock">⚓</div><span class="eyebrow">ACESSO RESTRITO</span><h1>Área do capitão</h1><p class="muted">Esta entrada é exclusiva para a administração do jogo.</p><?php if($erro): ?><div class="alert"><?= e($erro) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>E-mail administrativo<input type="email" name="email" required placeholder="admin@cacaotesouro.local"></label><label>Senha<input type="password" name="senha" required placeholder="Sua senha de administrador"></label><button class="btn btn-primary full">Entrar na administração</button></form><a class="back-link" href="../index.php">← Voltar ao site</a></section>
<?php require '../includes/footer.php'; ?>
