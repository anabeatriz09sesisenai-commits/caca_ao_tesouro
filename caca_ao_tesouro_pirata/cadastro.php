<?php
require_once 'config.php';
if (jogador()) { header('Location: ilhas.php'); exit; }
$erro='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    validar_csrf();
    $nome=trim($_POST['nome']??''); $apelido=trim($_POST['apelido']??'');
    $email=mb_strtolower(trim($_POST['email']??'')); $senha=$_POST['senha']??'';
    if ($nome==='' || $apelido==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) $erro='Preencha todos os campos com informações válidas.';
    elseif (strlen($senha)<6) $erro='Sua senha precisa ter pelo menos 6 caracteres.';
    else {
        $q=$pdo->prepare('SELECT id FROM usuarios WHERE email=? OR apelido=?'); $q->execute([$email,$apelido]);
        if ($q->fetch()) $erro='Esse e-mail ou apelido já está em uso. Escolha outro.';
        else {
            $q=$pdo->prepare("INSERT INTO usuarios (nome,apelido,email,senha,perfil) VALUES (?,?,?,?,'jogador')");
            $q->execute([$nome,$apelido,$email,password_hash($senha,PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['usuario']=['id'=>(int)$pdo->lastInsertId(),'nome'=>$nome,'apelido'=>$apelido,'perfil'=>'jogador'];
            header('Location: ilhas.php'); exit;
        }
    }
}
$pageTitle='Criar conta'; require 'includes/header.php';
?>
<section class="auth-layout"><div class="auth-art"><img src="assets/tubarao.png" alt=""><h2>Entre para a tripulação!</h2><p>Seu próximo grande tesouro começa com uma conta.</p></div>
<form class="form-card" method="post"><span class="eyebrow">NOVO MARUJO A BORDO</span><h1>Criar conta</h1><p class="muted">Preencha seus dados para salvar suas aventuras.</p>
<?php if($erro): ?><div class="alert"><?= e($erro) ?></div><?php endif; ?>
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Nome completo<input name="nome" required maxlength="100" value="<?= e($_POST['nome']??'') ?>" placeholder="Como podemos te chamar?"></label>
<label>Apelido<input name="apelido" required maxlength="40" value="<?= e($_POST['apelido']??'') ?>" placeholder="Seu nome de pirata"></label>
<label>E-mail<input type="email" name="email" required maxlength="150" value="<?= e($_POST['email']??'') ?>" placeholder="voce@email.com"></label>
<label>Senha<input type="password" name="senha" required minlength="6" maxlength="100" placeholder="Pelo menos 6 caracteres"></label>
<button class="btn btn-primary full" type="submit">Criar minha conta <span>➜</span></button><p class="form-foot">Já faz parte da tripulação? <a href="login.php">Entrar</a></p></form></section>
<?php require 'includes/footer.php'; ?>
