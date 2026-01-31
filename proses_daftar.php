<?php
include 'config.php';

$nama   = $_POST['nama'];
$umur   = $_POST['umur'];
$hp     = $_POST['hp'];
$alamat = $_POST['alamat'];
$paket  = $_POST['paket'];

// Simpan ke database
$query = "INSERT INTO pendaftaran (nama, umur, hp, alamat, paket, status)
          VALUES ('$nama','$umur','$hp','$alamat','$paket','Aktif')";
mysqli_query($conn, $query);

// PESAN WHATSAPP (TANPA ID)
$pesan = "Halo Pak Admin TennisInKuy,
Nama: $nama
Umur: $umur tahun
Level: $paket
Saya sudah melakukan pembayaran.";

// Encode pesan
$pesan_wa = urlencode($pesan);

// Redirect ke WhatsApp
header("Location: https://wa.me/6282282626165?text=$pesan_wa");
exit;
