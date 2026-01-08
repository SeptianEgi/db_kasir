<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

// BUAT TRANSAKSI BARU
if (!isset($_SESSION['transaksi_id'])) {
    mysqli_query($conn, "INSERT INTO transaksi (user_id, total) VALUES ('$_SESSION[user_id]', 0)");
    $_SESSION['transaksi_id'] = mysqli_insert_id($conn);
}

// TAMBAH ITEM
if (isset($_POST['tambah'])) {
    $produk_id = $_POST['produk_id'];
    $qty = $_POST['qty'];

    $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE produk_id='$produk_id'"));
    $harga = $p['harga'];
    $subtotal = $harga * $qty;

    mysqli_query($conn, "
        INSERT INTO detail_transaksi (transaksi_id, produk_id, qty, harga, subtotal)
        VALUES ('$_SESSION[transaksi_id]', '$produk_id', '$qty', '$harga', '$subtotal')
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Kasir</title>
    <style>
        body {
            margin:0;
            font-family:Arial;
            background:#0f172a;
            color:#e5e7eb;
        }

        .box {
            background:#020617;
            width:700px;
            margin:40px auto;
            padding:25px;
            border-radius:14px;
            box-shadow:0 20px 50px rgba(0,0,0,.7);
        }

        h2, h3 { margin-top:0; }

        select, input {
            padding:10px;
            border-radius:8px;
            border:1px solid #1e293b;
            background:#020617;
            color:#e5e7eb;
        }

        button {
            padding:10px 16px;
            border:none;
            border-radius:8px;
            background:#38bdf8;
            color:#020617;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover { background:#0ea5e9; }

        table {
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        th, td {
            border:1px solid #1e293b;
            padding:10px;
            text-align:center;
        }

        th { background:#020617; }

        .nav {
            margin-top:20px;
        }

        .nav a {
            text-decoration:none;
            color:#38bdf8;
            margin-right:15px;
            font-weight:bold;
        }

        .nav a:hover { text-decoration:underline; }
    </style>
</head>
<body>

<div class="box">
    <h2>🧾 Transaksi Kasir</h2>
    <p>Kasir: <b><?= $_SESSION['nama']; ?></b></p>

    <form method="POST">
        <select name="produk_id" required>
            <option value="">-- Pilih Produk --</option>
            <?php
            $produk = mysqli_query($conn, "SELECT * FROM produk");
            while ($p = mysqli_fetch_assoc($produk)) {
            ?>
            <option value="<?= $p['produk_id']; ?>">
                <?= $p['nama_produk']; ?> (Rp<?= number_format($p['harga']); ?>)
            </option>
            <?php } ?>
        </select>

        <input type="number" name="qty" min="1" placeholder="Qty" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <hr>

    <h3>Detail Transaksi</h3>

    <table>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $total = 0;
        $detail = mysqli_query($conn, "
            SELECT d.*, p.nama_produk 
            FROM detail_transaksi d
            JOIN produk p ON d.produk_id = p.produk_id
            WHERE d.transaksi_id='$_SESSION[transaksi_id]'
        ");

        if (mysqli_num_rows($detail) == 0) {
            echo "<tr><td colspan='5'>Belum ada item</td></tr>";
        }

        while ($d = mysqli_fetch_assoc($detail)) {
            $total += $d['subtotal'];
        ?>
        <tr>
            <td><?= $d['nama_produk']; ?></td>
            <td><?= $d['qty']; ?></td>
            <td>Rp<?= number_format($d['harga']); ?></td>
            <td>Rp<?= number_format($d['subtotal']); ?></td>
            <td>
                <a href="hapus_item.php?id=<?= $d['detail_id']; ?>" style="color:#f87171"
                   onclick="return confirm('Hapus item ini?')">✖</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h3>Total: Rp<?= number_format($total); ?></h3>

    <?php
    mysqli_query($conn, "UPDATE transaksi SET total='$total' WHERE transaksi_id='$_SESSION[transaksi_id]'");
    ?>

    <div class="nav">
        <a href="dashboard.php">🏠 Home</a>
        <a href="selesai.php">💰 Selesai & Bayar</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

</body>
</html>
