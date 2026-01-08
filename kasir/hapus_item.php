<?php
session_start();
include "../config/koneksi.php";

$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM detail_transaksi WHERE detail_id='$id'");
$d = mysqli_fetch_assoc($q);

// BALIKIN STOK
mysqli_query($conn, "
    UPDATE produk 
    SET stok = stok + '$d[qty]' 
    WHERE produk_id = '$d[produk_id]'
");

// HAPUS ITEM
mysqli_query($conn, "DELETE FROM detail_transaksi WHERE detail_id='$id'");

header("Location: transaksi.php");
