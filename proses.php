
<?php

session_start();

// Membaca data daripada borang
$nama = $_POST['nama'];
$ic = $_POST['ic'];
$umur = $_POST['umur'];
$jantina = $_POST['jantina'];
$kursus = $_POST['kursus'];
$alamat = $_POST['alamat'];

// Menyimpan data dalam SESSION
$_SESSION['nama'] = $nama;
$_SESSION['ic'] = $ic;
$_SESSION['umur'] = $umur;
$_SESSION['jantina'] = $jantina;
$_SESSION['kursus'] = $kursus;
$_SESSION['alamat'] = $alamat;

// Pergi ke halaman papar.php
header("Location: papar.php");
exit();

?>
