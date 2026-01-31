<?php
$conn = mysqli_connect("localhost", "root", "", "tennisinkuy");

if (!$conn) {
    die("Koneksi database gagal!");
}
