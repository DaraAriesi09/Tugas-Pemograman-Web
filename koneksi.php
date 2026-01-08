<?php
$koneksi = mysqli_connect("localhost","root","","dbkuliah");
if  (!$koneksi) {
    die("Koneksi GAGAL");
} else {
    echo "Koneksi BERHASIL";
}
?>
