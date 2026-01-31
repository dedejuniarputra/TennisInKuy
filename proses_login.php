<?php
session_start();
include 'config.php';

$login    = $_POST['login'];      // username atau email
$password = md5($_POST['password']);

$query = mysqli_query($conn, "
    SELECT * FROM users
    WHERE (username='$login' OR email='$login')
    LIMIT 1
");

$user = mysqli_fetch_assoc($query);

if ($user && $user['password'] === $password) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama']    = $user['nama'];
    $_SESSION['role']    = $user['role'];

    // ROLE BASED REDIRECT
    if ($user['role'] == 1) {
        // ADMIN
        header("Location: admin/index.php");
        exit;
    } elseif ($user['role'] == 2) {
        // USER
        header("Location: index.php");
        exit;
    }
} else {
    echo "<script>
        alert('Username / Email atau Password salah');
        window.location='login.php';
    </script>";
}
