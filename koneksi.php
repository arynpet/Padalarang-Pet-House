<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "padalarang_pet_house";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>