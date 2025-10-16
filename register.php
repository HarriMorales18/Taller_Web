<?php
require 'db.php';
require 'helpers.php';
$errors=[];$name='';$email='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verify_tkn($_POST['tkn']??'')){$errors[]='TOKEN';}
    $name=trim($_POST['name']??'');
    $email=trim($_POST['email']??'');
    $p=$_POST['password']??'';
    $p2=$_POST['password2']??'';
    if($name===''||$email===''||$p===''){$errors[]='EMPTY';}
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){$errors[]='EMAIL';}
    if($p!==$p2){$errors[]='PASSMATCH';}
    if(strlen($p)<6){$errors[]='PASSLEN';}
    if(empty($errors)){
        $s=$conn->prepare('SELECT id FROM usuarios WHERE email=?');
        $s->bind_param('s',$email);
        $s->execute();
        $s->store_result();
        if($s->num_rows>0){$errors[]='EXISTS';}
        else{
            $h=password_hash($p,PASSWORD_DEFAULT);
            $ins=$conn->prepare('INSERT INTO usuarios(nombre,email,password)VALUES(?,?,?)');
            $ins->bind_param('sss',$name,$email,$h);
            if($ins->execute()){
                $_SESSION['user_id']=$ins->insert_id;
                $_SESSION['user_name']=$name;
                header('Location: materias.php');exit;
            }else{$errors[]='ERR';}
            $ins->close();
        }
        $s->close();
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registrar</title><link rel="stylesheet" href="styles.css"><script src="app.js" defer></script></head><body><div class="auth-wrap"><form method="post" class="card" id="regForm" novalidate><h2>Crear cuenta</h2><?php foreach($errors as $e):?><div class="msg error"><?=esc($e)?></div><?php endforeach;?><input name="name" placeholder="Nombre" value="<?=esc($name)?>" required maxlength="100"><input name="email" placeholder="Correo" value="<?=esc($email)?>" required><input type="password" name="password" placeholder="Contraseña" required minlength="6"><input type="password" name="password2" placeholder="Repetir contraseña" required minlength="6"><input type="hidden" name="tkn" value="<?=tkn()?>"><button class="btn" type="submit">Registrar</button><p class="small">¿Ya tienes cuenta? <a href="login.php">Entrar</a></p></form></div></body></html>