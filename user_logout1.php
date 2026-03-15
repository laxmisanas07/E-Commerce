<?php
session_start();


session_destroy();
//header('location:index.php');
echo "<script>";
echo 'window.location.href="user_login.php";';
echo "</script>";
?>