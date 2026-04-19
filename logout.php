<?php
session_start();
unset($_SESSION['namauser']);
session_destroy();
header('location:login.php');
?>