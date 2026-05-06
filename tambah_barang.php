<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Barang</title>

<style>
body {
    margin: 0;
    display: flex;
    font-family: 'Segoe UI', sans-serif;
    background: #00386d;
    color: white;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: #001e57;
    padding: 20px;
    border-right: 2px solid rgb(255, 255, 255);
    height: 100vh;
}

.sidebar h2 {
    color: #0ff;
    text-align: center;
}

.sidebar a {
    display: block;
    padding: 10px;
    margin: 10px 0;
    color: #0ff;
    text-decoration: none;
    border-radius: 6px;
}

.sidebar a:hover {
    background: #0ff;
    color: black;
}

/* Content */
.content {
    flex: 1;
    padding: 30px;
}

/* Form */
.form-box {
    background: #111827;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #0ff;
    width: 400px;
}

.form-box h3 {
    color: #0ff;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    background: #020617;
    border: 1px solid #0ff;
    color: #0ff;
    border-radius: 6px;
}

button {
    width: 100%;
    padding: 10px;
    background: #0ff;
    border: none;
    color: black;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #00cccc;
}

.back {
    display: inline-block;
    margin-top: 10px;
    color: #0ff;
    text-decoration: none;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>⚡ ADMIN</h2>
    <a href="admin.php">Dashboard</a>
    <a href="tampil_barang.php">Data Barang</a>
    <a href="tampil_transaksi.php">Transaksi</a>
    <a href="logout.php">Logout</a>
</div>

<!-- Content -->
<div class="content">
    <div class="form-box">
        <h3>➕ Tambah Barang</h3>

        <form method="POST" action="proses_tambah_barang.php">
            <input type="text" name="nama_barang" placeholder="Nama Barang" required>
            <input type="number" name="harga" placeholder="Harga" required>

            <!-- 🔥 INI YANG DITAMBAHKAN -->
            <input type="number" name="stok" placeholder="Stok Barang" required>

            <button type="submit">Simpan</button>
        </form>

        <a href="tampil_barang.php" class="back">← Kembali</a>
    </div>
</div>

</body>
</html>