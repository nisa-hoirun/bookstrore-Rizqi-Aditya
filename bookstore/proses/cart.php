<?php
session_start();
include "../config/koneksi.php";

$user_id = $_SESSION['user']['id'];
$buku_id = $_GET['id'];

mysqli_query($conn, "INSERT INTO cart VALUES('', '$user_id','$buku_id',1)");

header("Location: ../user/cart.php");