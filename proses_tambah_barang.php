<?php
include "koneksi.php";

$pesan = "";
$status = "";

// Proses tambah barang
if (isset($_POST['nama_barang'])) {

    $nama  = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok  = intval($_POST['stok']);

    $query = mysqli_query($conn, 
        "INSERT INTO barang (nama_barang, harga, stok) 
         VALUES ('$nama', '$harga', '$stok')"
    );

    if ($query) {
        $pesan = "Barang berhasil ditambahkan!";
        $status = "success";
    } else {
        $pesan = "Error: " . mysqli_error($conn);
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Barang</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    background: #0053a0;
    color: white;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: #002966;
    padding: 20px;
    height: 100vh;
    border-right: 2px solid #22c55e;
}

.sidebar h2 {
    text-align: center;
    color: #22c55e;
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    padding: 12px;
    margin: 10px 0;
    color: #22c55e;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #22c55e;
    color: black;
    transform: translateX(5px);
}

/* CONTENT */
.content {
    flex: 1;
    padding: 30px;
}

/* FORM */
.form-box {
    background: #111827;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #22c55e;
    width: 350px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    animation: fadeIn 0.5s ease;
}

.form-box h3 {
    color: #22c55e;
    margin-bottom: 15px;
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #22c55e;
    background: #020617;
    color: white;
}

button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #22c55e, #4ade80);
    border: none;
    color: black;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
}

/* ALERT */
.alert {
    padding: 12px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 15px;
    animation: slideDown 0.5s ease;
}

.success {
    background: #22c55e;
    color: black;
}

.error {
    background: #ef4444;
}

/* LOADING */
.loading {
    display: none;
    text-align: center;
    margin-top: 10px;
}

.loading span {
    display: inline-block;
    width: 10px;
    height: 10px;
    background: #22c55e;
    border-radius: 50%;
    margin: 3px;
    animation: bounce 0.6s infinite alternate;
}

.loading span:nth-child(2) { animation-delay: 0.2s; }
.loading span:nth-child(3) { animation-delay: 0.4s; }

/* ANIMASI */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px);}
    to { opacity: 1; transform: translateY(0);}
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px);}
    to { opacity: 1; transform: translateY(0);}
}

@keyframes bounce {
    from { transform: translateY(0);}
    to { transform: translateY(-10px);}
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>⚡ ADMIN</h2>
    <a href="admin.php">Dashboard</a>
    <a href="tampil_barang.php">Data Barang</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">

    <div class="form-box">
        <h3>➕ Tambah Barang</h3>

        <?php if ($pesan): ?>
            <div class="alert <?= $status ?>">
                <?= $pesan ?>
            </div>
        <?php endif; ?>

        <form method="POST" onsubmit="showLoading()">
            <input type="text" name="nama_barang" placeholder="Nama Barang" required>
            <input type="number" name="harga" placeholder="Harga" required>
            <input type="number" name="stok" placeholder="Stok" required>
            <button type="submit">Simpan</button>

            <div class="loading" id="loading">
                <span></span><span></span><span></span>
            </div>
        </form>
    </div>

</div>

<script>
function showLoading() {
    document.getElementById('loading').style.display = 'block';
}

// auto hilangkan notifikasi
setTimeout(() => {
    let alert = document.querySelector('.alert');
    if (alert) {
        alert.style.display = 'none';
    }
}, 3000);
</script>

</body>
</html>