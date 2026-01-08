<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

// RINGKASAN HARI INI
$hariIni = date('Y-m-d');

$totalTransaksi = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM transaksi WHERE DATE(tanggal)='$hariIni'"
))['total'];

$totalOmzet = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(total) total FROM transaksi WHERE DATE(tanggal)='$hariIni'"
))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>
    <style>
        body { margin:0; font-family:Arial; background:#0f172a; color:#e5e7eb; }
        .navbar {
            background:#020617;
            padding:12px 20px;
            display:flex;
            justify-content:space-between;
        }
        .navbar a { color:#38bdf8; text-decoration:none; margin-left:15px; }

        .container { padding:20px; }

        .card {
            background:#020617;
            padding:20px;
            border-radius:12px;
            width:220px;
            display:inline-block;
            margin-right:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.6);
        }

        .btn {
            display:inline-block;
            padding:12px 18px;
            background:#38bdf8;
            color:#020617;
            border-radius:8px;
            text-decoration:none;
            margin-right:10px;
            font-weight:bold;
        }

        table {
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th, td {
            border:1px solid #1e293b;
            padding:8px;
            text-align:center;
        }

        th { background:#020617; }
    </style>
</head>
<body>

<div class="navbar">
    <b>☕ Dashboard Kasir</b>
    <div>
        <?= $_SESSION['nama']; ?>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2><?= $totalTransaksi; ?></h2>
        <p>Transaksi Hari Ini</p>
    </div>

    <div class="card">
        <h2>Rp<?= number_format($totalOmzet ?? 0); ?></h2>
        <p>Omzet Hari Ini</p>
    </div>

    <br><br>

    <a class="btn" href="transaksi.php">➕ Transaksi Baru</a>

    <h3>Transaksi Terakhir</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Tanggal</th>
        </tr>

        <?php
        $q = mysqli_query($conn,
            "SELECT * FROM transaksi ORDER BY transaksi_id DESC LIMIT 5"
        );
        while ($d = mysqli_fetch_assoc($q)) {
        ?>
        <tr>
            <td><?= $d['transaksi_id']; ?></td>
            <td>Rp<?= number_format($d['total']); ?></td>
            <td><?= $d['tanggal']; ?></td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
