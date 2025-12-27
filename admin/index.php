<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background: #f4f6f9;
        }
        .sidebar {
            width: 230px;
            height: 100vh;
            background: linear-gradient(-135deg, #4158d0, #c850c0);
            position: fixed;
            color: white;
            padding: 20px;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }
        .content {
            margin-left: 250px;
            padding: 30px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            max-width: 600px;
        }
        .logout {
            margin-top: 30px;
            display: inline-block;
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="#">Dashboard</a>
    <a href="#">Kelola User</a>
    <a href="#">Laporan</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">
    <div class="card">
        <h2>Selamat Datang Admin 👑</h2>
        <p>Halo, <b><?= $_SESSION['username']; ?></b></p>
        <p>Anda login sebagai <b>Administrator</b>.</p>
    </div>
</div>

</body>
</html>
