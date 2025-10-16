<?php
require 'db.php';
require 'helpers.php';
if(!isset($_SESSION['user_id'])){header('Location: login.php');exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'||!verify_tkn($_POST['tkn']??'')){flash_set('TOKEN');header('Location: materias.php');exit;}
$action=$_GET['action']??'';
if($action==='create'){ $nombre=trim($_POST['nombre']??'');$codigo=trim($_POST['codigo']??'');$creditos=intval($_POST['creditos']??0); if($nombre===''||$codigo===''||$creditos<1){flash_set('INVALID');header('Location: materia_form.php?action=create');exit;} $ins=$conn->prepare('INSERT INTO materias(nombre,codigo,creditos)VALUES(?,?,?)');$ins->bind_param('ssi',$nombre,$codigo,$creditos);$ins->execute();$ins->close();flash_set('CREATED');header('Location: materias.php');exit;}
if($action==='edit'){ $id=intval($_GET['id']??0);$nombre=trim($_POST['nombre']??'');$codigo=trim($_POST['codigo']??'');$creditos=intval($_POST['creditos']??0); if($id<=0||$nombre===''||$codigo===''||$creditos<1){flash_set('INVALID');header('Location: materias.php');exit;} $up=$conn->prepare('UPDATE materias SET nombre=?,codigo=?,creditos=? WHERE id=?');$up->bind_param('ssii',$nombre,$codigo,$creditos,$id);$up->execute();$up->close();flash_set('UPDATED');header('Location: materias.php');exit;}
if($action==='delete'){ $id=intval($_GET['id']??0); if($id<=0){flash_set('INVALID');header('Location: materias.php');exit;} $del=$conn->prepare('DELETE FROM materias WHERE id=?');$del->bind_param('i',$id);$del->execute();$del->close();flash_set('DELETED');header('Location: materias.php');exit;}
flash_set('UNKNOWN');header('Location: materias.php');exit;
?>