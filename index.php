<?php
session_start();
if(!isset($_SESSION['login'])) {
  header("Location:login.php");
}
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Mata Kuliah</title></head>
<body>
<h2>Selamat datang, <?php echo $_SESSION['login']; ?></h2>
<h3>Daftar Mata Kuliah</h3>
<table border="1" cellpadding="5">
<tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th></tr>
<?php
$data = mysqli_query($koneksi,"SELECT * FROM matakuliah");
while($d = mysqli_fetch_array($data)){
  echo "<tr>
        <td>$d[kode_mk]</td>
        <td>$d[nama_mk]</td>
        <td>$d[sks]</td>
        </tr>";
}
?>
</table>

<br><a href="logout.php">Logout</a>
</body>
</html>
