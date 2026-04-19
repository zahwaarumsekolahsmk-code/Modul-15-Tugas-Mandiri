<?php
session_start();

$username_db = "admin";
$password_db = "123";

$username = $_POST['username'];
$password = $_POST['password'];

if ($username == $username_db AND $password == $password_db) {
    $_SESSION['namauser'] = $username;
    header('location:tampil.php');
} else {
    echo "Username atau Password salah!";
    echo "<br><a href='login.php'>Kembali ke Login</a>";
}
?>