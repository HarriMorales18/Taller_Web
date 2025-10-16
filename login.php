<?php
require 'db.php';
require 'helpers.php';
$errors=[];$email='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verify_tkn($_POST['tkn']??'')){$errors[]='TOKEN';}
    $email=trim($_POST['email']??'');
    $p=$_POST['password']??'';
    if($email===''||$p===''){$errors[]='EMPTY';}
    if(empty($errors)){
        $s=$conn->prepare('SELECT id,nombre,password FROM usuarios WHERE email=?');
        $s->bind_param('s',$email);
        $s->execute();$s->store_result();
        if($s->num_rows===1){$s->bind_result($id,$name,$h);$s->fetch();if(password_verify($p,$h)){session_regenerate_id(true);$_SESSION['user_id']=$id;$_SESSION['user_name']=$name;header('Location: materias.php');exit;}else{$errors[]='INVALID';}}else{$errors[]='INVALID';}$s->close();
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title><link rel="stylesheet" href="styles.css"><script src="app.js" defer></script></head><body><div class="auth-wrap"><form method="post" class="card" id="loginForm" novalidate><h2>Entrar</h2><?php foreach($errors as $e):?><div class="msg error"><?=esc($e)?></div><?php endforeach;?><input name="email" placeholder="Correo" value="<?=esc($email)?>" required><input type="password" name="password" placeholder="Contraseña" required><input type="hidden" name="tkn" value="<?=tkn()?>"><button class="btn" type="submit">Entrar</button><p class="small">¿No tienes cuenta? <a href="register.php">Crear cuenta</a></p></form></div></body></html>