<?php
require_once 'config.php';
if (jogador()) { header('Location: ilhas.php'); exit; }
$erro='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    validar_csrf();
    $email=mb_strtolower(trim($_POST['email']??'')); $senha=$_POST['senha']??'';
    $q=$pdo->prepare("SELECT id,nome,apelido,email,senha,perfil FROM usuarios WHERE email=? AND perfil='jogador'"); $q->execute([$email]); $u=$q->fetch();
    if ($u && password_verify($senha,$u['senha'])) {
        session_regenerate_id(true); unset($u['senha']); $_SESSION['usuario']=$u;
        header('Location: ilhas.php'); exit;
    } else $erro='E-mail ou senha incorretos.';
}
$pageTitle='Entrar'; require 'includes/header.php';
?>
<section class="auth-layout"><div class="auth-art"><img src="assets/tubarao.png" alt=""><h2>Sentimos sua falta, marujo!</h2><p>As ilhas continuam cheias de segredos esperando por você.</p></div>
<form class="form-card compact" method="post"><span class="eyebrow">BEM-VINDO DE VOLTA</span><h1>Entrar no jogo</h1><p class="muted">Acesse sua conta de jogador.</p>
<?php if($erro): ?><div class="alert"><?= e($erro) ?></div><?php endif; ?>
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>E-mail<input type="email" name="email" required autocomplete="email" placeholder="voce@email.com"></label>
<label>Senha<input type="password" name="senha" required autocomplete="current-password" placeholder="Sua senha"></label>
<button class="btn btn-primary full">Entrar e jogar <span>➜</span></button><p class="form-foot">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p></form></section>
<?php require 'includes/footer.php'; ?>
