<?php
$DB_HOST='localhost';
$DB_USER='root';
$DB_PASS='';
$DB_NAME='asignaturas_db';
$conn=new mysqli($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);
if($conn->connect_error){die('DB_CONN_ERR');}
$conn->set_charset('utf8mb4');
session_start();
if(empty($_SESSION['initiated'])){session_regenerate_id(true);$_SESSION['initiated']=1;}
?>