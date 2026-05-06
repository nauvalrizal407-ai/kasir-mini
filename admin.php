<?php
session_start();
include "koneksi.php";

if ($_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}

// ===== AMAN DARI ERROR =====

// Barang
$q1 = mysqli_query($conn, "SELECT * FROM barang");
$barang = $q1 ? mysqli_num_rows($q1) : 0;

// Transaksi
$q2 = mysqli_query($conn, "SELECT * FROM transaksi");
$transaksi = $q2 ? mysqli_num_rows($q2) : 0;

// Pemasukan
$pemasukan = 0;
$q3 = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi");
if ($q3) {
    $data = mysqli_fetch_assoc($q3);
    $pemasukan = $data['total'] ?? 0;
}

// Diskon (cek dulu tabelnya ada atau tidak)
$diskon = 0;
$cek = mysqli_query($conn, "SHOW TABLES LIKE 'diskon'");
if ($cek && mysqli_num_rows($cek) > 0) {
    $q4 = mysqli_query($conn, "SELECT * FROM diskon");
    $diskon = $q4 ? mysqli_num_rows($q4) : 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* BACKGROUND ANIMASI */
body {
    display: flex;
    background: linear-gradient(270deg, #002046, #002c6e, #002b5c);
    background-size: 600% 600%;
    animation: gradientBG 10s ease infinite;
    color: white;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: rgb(0, 24, 59);
    backdrop-filter: blur(12px);
    padding: 20px;
    height: 100vh;
    border-right: 2px solid #ffffff;
}

.sidebar h2 {
    text-align: center;
    color: #ffffff;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px;
    margin: 10px 0;
    color: #ffffff;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #ffffff;
    color: black;
    transform: translateX(8px);
}

/* CONTENT */
.content {
    flex: 1;
    padding: 30px;
    animation: fadeIn 0.8s ease;
}

.header {
    font-size: 28px;
    margin-bottom: 25px;
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 20px;
}

.card {
    position: relative;
    background: rgb(0, 27, 61);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    border: 1px solid rgb(255, 255, 255);
    transition: 0.4s;
    cursor: pointer;
    overflow: hidden;
}

/* glow effect */


.card:hover::before {
    top: 100%;
    left: 100%;
}

.card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 25px #ffffff;
}

/* isi */
.card h3 {
    color: #ffffff;
}

.card p {
    color: #ccc;
    font-size: 14px;
}

.number {
    font-size: 28px;
    font-weight: bold;
    margin-top: 10px;
}

/* ANIMASI */
@keyframes fadeIn {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
}

@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}
</style>
</head>

<body>

<div class="sidebar">
    <h2> ADMIN</h2>
    <a href="admin.php"> Dashboard</a>
    <a href="barang.php"> Data Barang</a>
    <a href="tampil_transaksi.php"> Transaksi</a>
    <a href="diskon.php"> Diskon</a>
    <a href="logout.php"> Logout</a>
</div>

<div class="content">
    <div class="header"> Dashboard Admin</div>

    <div class="cards">

        <div class="card" onclick="location.href='barang.php'">
            <h3> Barang</h3>
            <p>Total barang</p>
            <div class="number"><?= $barang ?></div>
        </div>

        <div class="card" onclick="location.href='tampil_transaksi.php'">
            <h3> Transaksi</h3>
            <p>Total transaksi</p>
            <div class="number"><?= $transaksi ?></div>
        </div>

        <div class="card" onclick="location.href='diskon.php'">
            <h3> Diskon</h3>
            <p>Jumlah diskon</p>
            <div class="number"><?= $diskon ?></div>
        </div>

        <div class="card">
            <h3> Pemasukan</h3>
            <p>Total penjualan</p>
            <div class="number">Rp <?= number_format($pemasukan,0,',','.') ?></div>
        </div>

        <div class="card" onclick="location.href='logout.php'">
            <h3> Logout</h3>
            <p>Keluar dari sistem</p>
        </div>

    </div>
</div>

</body>
</html>