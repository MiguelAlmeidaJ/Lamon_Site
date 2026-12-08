<?php
require dirname(__DIR__).'/includes/app.php';
$error='';
if(empty(cfg()['setup_key'])||cfg()['setup_key']==='SUBSTITUA_POR_UMA_CHAVE_ALEATORIA_LONGA'||cfg()['setup_key']==='TROQUE_POR_CHAVE_LONGA_ALEATORIA'){http_response_code(503);exit('Defina uma setup_key segura em config.php antes da instalação.');}
try{$hasTable=(bool)db()->query("SHOW TABLES LIKE 'admin_users'")->fetchColumn();if($hasTable&&(int)db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn()>0)go('admin/index.php');}catch(Throwable $e){$error='Banco indisponível: '.$e->getMessage();}
if($_SERVER['REQUEST_METHOD']==='POST'){check();try{
 if(!hash_equals((string)cfg()['setup_key'],(string)($_POST['key']??'')))throw new RuntimeException('Chave de instalação incorreta.');
 $email=trim((string)($_POST['email']??''));$pw=(string)($_POST['password']??'');
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<12)throw new RuntimeException('Informe e-mail válido e senha com pelo menos 12 caracteres.');
 migrate();
 if((int)db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn()>0)throw new RuntimeException('Admin já existe.');
 $q=db()->prepare('INSERT INTO admin_users (email,password_hash) VALUES (?,?)');$q->execute([$email,password_hash($pw,PASSWORD_DEFAULT)]);
 session_regenerate_id(true);$_SESSION['uid']=(int)db()->lastInsertId();notice('Instalação concluída. Retire setup_key do config.php.');go('admin/index.php');
}catch(Throwable $e){$error=$e->getMessage();}}
head('Instalação inicial');?>
<main class="auth-bg"><div class="auth-card"><div class="mb-4"><?=brand()?></div><span class="eyebrow">PRIMEIRO ACESSO</span><h1>Instalar Lamon</h1><p>Informe a chave configurada em <code>config.php</code> para aplicar as migrations e criar seu usuário administrador.</p><?php if($error):?><div class="alert alert-danger"><?=h($error)?></div><?php endif;?><form method="post"><?=token()?><label class="form-label">Chave de instalação</label><input class="form-control mb-3" name="key" type="password" required><label class="form-label">E-mail administrador</label><input class="form-control mb-3" name="email" type="email" required><label class="form-label">Senha forte (mínimo 12 caracteres)</label><input class="form-control mb-4" name="password" type="password" minlength="12" required><button class="btn btn-primary w-100">Instalar e criar administrador</button></form><p class="small text-muted mt-3">Após instalar, remova a chave de instalação do arquivo de configuração.</p></div></main></body></html>
