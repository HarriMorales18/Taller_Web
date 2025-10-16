<?php
require 'db.php';
require 'helpers.php';
if(!isset($_SESSION['user_id'])){header('Location: login.php');exit;}
$action=$_GET['action']??'create';
$id=intval($_GET['id']??0);
$mat=['nombre'=>'','codigo'=>'','creditos'=>3];
if($action==='edit'&&$id>0){$s=$conn->prepare('SELECT nombre,codigo,creditos FROM materias WHERE id=?');$s->bind_param('i',$id);$s->execute();$s->bind_result($n,$c,$cr);if($s->fetch()){$mat=['nombre'=>$n,'codigo'=>$c,'creditos'=>$cr];}else{header('Location: materias.php');exit;}$s->close();}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=($action==='edit'?'Editar':'Nueva')?> asignatura</title><link rel="stylesheet" href="styles.css"><script src="app.js" defer></script></head><body><div class="auth-wrap"><form method="post" class="card" id="matForm" action="materia_controller.php?action=<?=esc($action)?><?= $action==='edit' ? '&id='.esc($id) : '' ?>" novalidate><h2><?=($action==='edit'?'Editar':'Nueva')?> asignatura</h2><input name="nombre" placeholder="Nombre" value="<?=esc($mat['nombre'])?>" required maxlength="150"><input name="codigo" placeholder="Código" value="<?=esc($mat['codigo'])?>" required maxlength="30"><input name="creditos" type="number" placeholder="Créditos" value="<?=esc($mat['creditos'])?>" min="1" max="10" required><input type="hidden" name="tkn" value="<?=tkn()?>"><button class="btn" type="submit"><?=($action==='edit'?'Actualizar':'Crear')?></button><p class="small"><a href="materias.php">Volver</a></p></form></div></body></html>