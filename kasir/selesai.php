<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_SESSION['transaksi_id'])) {
    header("Location: transaksi.php");
    exit;
}

$transaksi_id = $_SESSION['transaksi_id'];

// JIKA BAYAR
if (isset($_POST['bayar'])) {
    $bayar = $_POST['bayar'];
    $total = $_POST['total'];
    $kembalian = $bayar - $total;

    mysqli_query($conn, "
        INSERT INTO pembayaran (transaksi_id, metode, bayar, kembalian)
        VALUES ('$transaksi_id', 'cash', '$bayar', '$kembalian')
    ");

    unset($_SESSION['transaksi_id']);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Transaksi Selesai</title>
        <style>
            body {
                margin:0;
                font-family:Arial;
                background:#0f172a;
                color:#e5e7eb;
                display:flex;
                justify-content:center;
                align-items:center;
                height:100vh;
            }
            .box {
                background:#020617;
                padding:30px;
                width:400px;
                border-radius:14px;
                text-align:center;
                box-shadow:0 20px 50px rgba(0,0,0,.7);
            }
            a {
                display:inline-block;
                margin:10px;
                padding:10px 16px;
                background:#38bdf8;
                color:#020617;
                border-radius:8px;
                text-decoration:none;
                font-weight:bold;
            }
            a:hover { background:#0ea5e9; }
        </style>
    </head>
    <body>

    <div class="box">
        <h2>✅ Transaksi Berhasil</h2>
        <p>Kembalian: <b>Rp<?= number_format($kembalian); ?></b></p>

        <a href="cetak_struk.php?transaksi_id=<?= $transaksi_id; ?>" target="_blank">
            🖨️ Cetak Struk
        </a><br>

        <a href="dashboard.php">🏠 Home</a>
        <a href="transaksi.php">🔁 Transaksi Baru</a>
    </div>

    </body>
    </html>
    <?php
    exit;
}

// AMBIL TOTAL
$q = mysqli_query($conn, "SELECT total FROM transaksi WHERE transaksi_id='$transaksi_id'");
$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
    <style>
        body {
            margin:0;
            font-family:Arial;
            background:#0f172a;
            color:#e5e7eb;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box {
            background:#020617;
            padding:30px;
            width:400px;
            border-radius:14px;
            box-shadow:0 20px 50px rgba(0,0,0,.7);
        }

        input {
            width:100%;
            padding:12px;
            border-radius:8px;
            border:1px solid #1e293b;
            background:#020617;
            color:#e5e7eb;
            margin-bottom:15px;
        }

        button {
            width:100%;
            padding:12px;
            background:#38bdf8;
            border:none;
            border-radius:8px;
            font-weight:bold;
            cursor:pointer;
            color:#020617;
        }

        button:hover { background:#0ea5e9; }

        a {
            color:#38bdf8;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>💳 Pembayaran</h2>
    <p>Total: <b>Rp<?= number_format($data['total']); ?></b></p>

    <form method="POST">
        <input type="hidden" name="total" value="<?= $data['total']; ?>">
        <input type="number" name="bayar" placeholder="Uang Bayar" required>
        <button type="submit">Bayar</button>
    </form>

    <a href="transaksi.php">⬅ Kembali</a>
</div>

</body>
</html>
