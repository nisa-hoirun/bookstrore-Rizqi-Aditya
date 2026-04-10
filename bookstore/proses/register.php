<?php
include "../config/koneksi.php";

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = md5($_POST['password']);

mysqli_query($conn, "INSERT INTO users VALUES('', '$nama','$email','$password','user')");

header("Location: ../user/login.php");