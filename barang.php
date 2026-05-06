<?php
session_start();
include "koneksi.php";

if ($_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}

// Proses tambah barang
if (isset($_POST['nama'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, 
        "INSERT INTO barang (nama_barang, harga, stok) 
         VALUES ('$nama', '$harga', '$stok')"
    );

    header("Location: barang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Barang</title>

<style>
body {
    margin: 0;
    display: flex;
    font-family: 'Segoe UI', sans-serif;
    background: #002c6e;
    color: white;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: #001a4d;
    padding: 20px;
    border-right: 2px solid rgb(255, 255, 255);
    height: 100vh;
}

.sidebar h2 {
    color: rgb(255, 255, 255);
    text-align: center;
}

.sidebar a {
    display: block;
    padding: 10px;
    margin: 10px 0;
    color: rgb(255, 255, 255);
    text-decoration: none;
    border-radius: 6px;
}

.sidebar a:hover {
    background: #ffffff;
    color: black;
}

/* Content */
.content {
    flex: 1;
    padding: 30px;
}

/* Form */
.form-box {
    background: #001a4d;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid rgb(255, 255, 255);
    width: 350px;
    margin-bottom: 20px;
}

.form-box h3 {
    color: rgb(255, 255, 255);
}

input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    background: #000000;
    border: 1px solid rgb(255, 255, 255);
    color: rgb(255, 255, 255);
    border-radius: 6px;
}

button {
    width: 100%;
    padding: 10px;
    background: rgb(255, 255, 255);
    border: none;
    color: black;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #ffffff;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: #000000;
}

th, td {
    padding: 10px;
    border: 1px solid rgb(255, 255, 255);
    text-align: center;
}

th {
    background: #001a4d;
    color: rgb(255, 255, 255);
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="admin.php">Dashboard</a>
    <a href="barang.php">Data Barang</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="logout.php">Logout</a>
</div>

<!-- Content -->
<div class="content">

    <!-- Form -->
    <div class="form-box">
        <h3>➕ Tambah Barang</h3>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Barang" required>
            <input type="number" name="harga" placeholder="Harga" required>
            <input type="number" name="stok" placeholder="Stok" required>
            <button type="submit">Simpan</button>
        </form>
    </div>

    <!-- Tabel -->
    <h3> Data Barang</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM barang");
$no = 1;

while ($d = mysqli_fetch_array($data)) {
?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_barang']; ?></td>
            <td>Rp <?= $d['harga']; ?></td>
            <td><?= $d['stok']; ?></td>
        </tr>
<?php } ?>

    </table>

</div>

</body>
</html>