<?php
session_start();

if($_POST['user']=='chema' && $_POST['password']=='1234') {
    $_SESSION['user']=$_POST['user'];
    header('Location: principal.php');
}else{
    $_SESSION['message']='El usuario y/o la contraseña son erroneos';
    header('Location: index.php');
}
