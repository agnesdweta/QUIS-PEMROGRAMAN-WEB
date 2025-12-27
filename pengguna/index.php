<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'pengguna') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pengguna</title>
    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background: #f2f2f2;
        }
        .navbar {
            background: linear-gradient(-135deg, #4158d0, #c850c0);
            padding: 15px 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .container {
            margin: 50px auto;
            width: 90%;
            max-width: 600px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #4158d0;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
        .btn.logout {
            background: #dc3545;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h3>Dashboard Pengguna</h3>
    <a href="../logout.php" style="color:white;text-decoration:none;">Logout</a>
</div>

<div class="container">
    <h2>Halo 👋</h2>
    <p>Selamat datang, <b><?= $_SESSION['username']; ?></b></p>
    <p>Anda login sebagai <b>Pengguna</b>.</p>

    <a href="../logout.php" class="btn logout">Logout</a>
</div>

</body>
</html>
