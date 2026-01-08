<?php
session_start();
include "koneksi.php";

$u = $_POST['username'];
$p = $_POST['password'];

$sql = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$u' AND password='$p'");

if(mysqli_num_rows($sql) > 0){
  $_SESSION['login'] = $u;
  header("Location:index.php");
} else {
  echo "Login gagal! <a href='login.php'>Coba lagi</a>";
}
?>
