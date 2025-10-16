<?php
function tkn(){if(empty($_SESSION['tkn'])){$_SESSION['tkn']=bin2hex(random_bytes(24));}return$_SESSION['tkn'];}
function verify_tkn($v){return isset($_SESSION['tkn'])&&hash_equals($_SESSION['tkn'],$v);}
function esc($s){return htmlspecialchars($s??'',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function flash_set($m){$_SESSION['flash']=$m;}
function flash_get(){if(!empty($_SESSION['flash'])){$m=$_SESSION['flash'];unset($_SESSION['flash']);return$m;}return null;}
?>