<?php
session_start();
include "../config/koneksi.php";

$email = $_POST['email'];
$password = md5($_POST['password']);

$data = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
$user = mysqli_fetch_assoc($data);

if($user){
    $_SESSION['user'] = $user;

    if($user['role'] == 'admin'){
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/index.php");
    }
} else {
    echo "Login gagal";
}