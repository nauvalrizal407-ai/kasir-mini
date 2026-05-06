<?php 
session_start();
include "koneksi.php";

if ($_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang</title>

<style>
body {
    margin: 0;
    display: flex;
    font-family: 'Segoe UI', sans-serif;
    background: #0f172a;
    color: white;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: #020617;
    padding: 20px;
    border-right: 2px solid #0ff;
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
    padding: 20px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: #111827;
}

th, td {
    padding: 10px;
    border: 1px solid #0ff;
    text-align: center;
}

th {
    background: #020617;
    color: #0ff;
}

/* Button */
.btn {
    padding: 6px 10px;
    background: red;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.btn:hover {
    background: darkred;
}

.tambah {
    display: inline-block;
    margin-bottom: 10px;
    padding: 8px 12px;
    background: #0ff;
    color: black;
    text-decoration: none;
    border-radius: 5px;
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
    <h3>📦 Data Barang</h3>

    <a href="tambah_barang.php" class="tambah">+ Tambah Barang</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM barang");

if (!$data) {
    die("Query error: " . mysqli_error($conn));
}

if (mysqli_num_rows($data) == 0) {
    echo "<tr><td colspan='4'>Data tidak ada</td></tr>";
} else {
    $no = 1;
    while ($d = mysqli_fetch_array($data)) {
?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_barang']; ?></td>
            <td>Rp <?= $d['harga']; ?></td>
            <td>
                <a href="hapus_barang.php?id=<?= $d['id']; ?>" 
                   class="btn"
                   onclick="return confirm('Yakin mau hapus?')">
                   Hapus
                </a>
            </td>
        </tr>
<?php
    }
}
?>
    </table>
</div>

</body>
</html>