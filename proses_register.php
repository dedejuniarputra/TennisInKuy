<?php
include 'config.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$email    = $_POST['email'];
$password = md5($_POST['password']); // (boleh kita upgrade nanti)
$role     = 2; // USER

// Cek username atau email sudah ada
$cek = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE username='$username' OR email='$email'"
);

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Username atau Email sudah digunakan');
        window.location='register.php';
    </script>";
    exit;
}

// Simpan user baru
mysqli_query(
    $conn,
    "INSERT INTO users (nama, username, email, password, role)
     VALUES ('$nama','$username','$email','$password','$role')"
);

// Setelah register → login
header("Location: login.php");
exit;
