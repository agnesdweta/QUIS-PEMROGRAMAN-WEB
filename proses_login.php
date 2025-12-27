<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// query AMAN
$query = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 1) {
    $data = mysqli_fetch_assoc($result);

    // JIKA PASSWORD BELUM HASH
    if ($password === $data['password']) {

        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] === 'admin') {
            header("Location: admin/index.php");
            exit;
        } elseif ($data['role'] === 'pengguna') {
            header("Location: pengguna/index.php");
            exit;
        }

    } else {
        echo "<script>alert('Password salah');window.location='login.php';</script>";
    }

} else {
    echo "<script>alert('Username tidak ditemukan');window.location='login.php';</script>";
}
