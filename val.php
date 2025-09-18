<?php 
session_start();
if($_SESSION['username']==null&&$_SESSION['success']==null){
    header('location:login.php');}
?>