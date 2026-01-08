<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// DATA RINGKAS
$totalTransaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM transaksi"))['total'];
$totalProduk    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM produk"))['total'];
$totalKasir     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM users WHERE role='kasir'"))['total'];
$totalOmzet     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) total FROM transaksi"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { margin:0; font-family:Arial; background:#f4f6f8; }
        .navbar {
            background:#2c3e50;
            color:white;
            padding:12px 20px;
            display:flex;
            justify-content:space-between;
        }
        .navbar a { color:white; text-decoration:none; margin-left:15px; }
        .container { padding:20px; }
        .card {
            background:white;
            padding:20px;
            border-radius:8px;
            width:220px;
            display:inline-block;
            margin-right:15px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="navbar">
    <b>Dashboard Admin</b>
    <div>
        <?= $_SESSION['nama']; ?>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2><?= $totalTransaksi; ?></h2>
        <p>Total Transaksi</p>
    </div>
    <div class="card">
        <h2><?= $totalProduk; ?></h2>
        <p>Total Produk</p>
    </div>
    <div class="card">
        <h2><?= $totalKasir; ?></h2>
        <p>Total Kasir</p>
    </div>
    <div class="card">
        <h2>Rp<?= number_format($totalOmzet); ?></h2>
        <p>Total Omzet</p>
    </div>

    <h3>📊 Grafik Penjualan Harian</h3>
    <canvas id="chart"></canvas>
</div>

<?php
$q = mysqli_query($conn, "
    SELECT DATE(tanggal) tgl, SUM(total) total
    FROM transaksi
    GROUP BY DATE(tanggal)
");

$label = [];
$data = [];

while ($d = mysqli_fetch_assoc($q)) {
    $label[] = $d['tgl'];
    $data[]  = $d['total'];
}
?>

<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($label); ?>,
        datasets: [{
            label: 'Total Penjualan',
            data: <?= json_encode($data); ?>,
            backgroundColor: '#3498db'
        }]
    }
});
</script>

</body>
</html>
