<?php
session_start();
if ($_SESSION['role'] != 'kasir') {
    header("Location: ../auth/login.php");
}
?>

<h2>Dashboard Kasir</h2>
<p>Selamat datang, <?= $_SESSION['nama']; ?></p>
<a href="../auth/logout.php">Logout</a>
