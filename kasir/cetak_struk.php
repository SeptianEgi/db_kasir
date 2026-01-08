<?php
include "../config/koneksi.php";
$transaksi_id = $_GET['transaksi_id'];

$q = mysqli_query($conn, "
    SELECT d.*, p.nama_produk
    FROM detail_transaksi d
    JOIN produk p ON d.produk_id = p.produk_id
    WHERE d.transaksi_id='$transaksi_id'
");

$t = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT t.*, u.nama 
    FROM transaksi t
    JOIN users u ON t.user_id = u.user_id
    WHERE t.transaksi_id='$transaksi_id'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Struk</title>
    <style>
        body {
            font-family: monospace;
        }
        .struk {
            width: 300px;
        }
        table {
            width: 100%;
        }
    </style>
</head>
<body onload="window.print()">

<div class="struk">
    <h3>STRUK PEMBAYARAN</h3>
    <p>
        Kasir: <?= $t['nama']; ?><br>
        Tanggal: <?= $t['tanggal']; ?>
    </p>

    <table>
        <?php while ($d = mysqli_fetch_assoc($q)) { ?>
        <tr>
            <td><?= $d['nama_produk']; ?></td>
            <td align="right"><?= $d['qty']; ?> x <?= number_format($d['harga']); ?></td>
        </tr>
        <?php } ?>
    </table>

    <hr>
    <p><b>Total: Rp<?= number_format($t['total']); ?></b></p>
    <p>Terima kasih 🙏</p>
</div>

</body>
</html>
