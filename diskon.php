<?php
session_start();
include "koneksi.php";

if ($_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}

$pesan = "";

// TAMBAH DISKON
if (isset($_POST['nama'])) {
    $nama = $_POST['nama'];
    $persen = $_POST['persen'];

    $q = mysqli_query($conn, 
        "INSERT INTO diskon (nama, persen) VALUES ('$nama','$persen')"
    );

    $pesan = $q ? "✅ Diskon berhasil ditambahkan" : "❌ Gagal menambahkan";
}

// HAPUS
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM diskon WHERE id='$_GET[hapus]'");
    header("location:diskon.php");
}

// AMBIL DATA
$data = mysqli_query($conn, "SELECT * FROM diskon");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Menu Diskon</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* BACKGROUND ANIMASI */
body{
    display:flex;
    background:linear-gradient(270deg,#141e30,#243b55,#0f2027);
    background-size:600% 600%;
    animation:gradientBG 10s ease infinite;
    color:white;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:rgba(0,0,0,0.7);
    backdrop-filter:blur(12px);
    padding:20px;
    height:100vh;
    border-right:2px solid #00f2fe;
}

.sidebar h2{
    text-align:center;
    color:#00f2fe;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    padding:12px;
    margin:10px 0;
    color:#00f2fe;
    text-decoration:none;
    border-radius:8px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#00f2fe;
    color:black;
    transform:translateX(6px);
}

/* CONTENT */
.content{
    flex:1;
    padding:30px;
    animation:fadeIn 0.7s ease;
}

/* FORM BOX */
.form-box{
    background:rgba(255,255,255,0.07);
    backdrop-filter:blur(10px);
    padding:20px;
    border-radius:12px;
    border:1px solid #00f2fe;
    margin-bottom:20px;
}

.form-box h3{
    color:#00f2fe;
    margin-bottom:10px;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #00f2fe;
    background:transparent;
    color:white;
}

button{
    width:100%;
    padding:10px;
    border:none;
    border-radius:6px;
    background:#00f2fe;
    color:black;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

/* ALERT */
.alert{
    padding:10px;
    margin-bottom:10px;
    border-radius:6px;
    text-align:center;
}

.success{ background:#00f2fe; color:black; }
.error{ background:red; }

/* TABLE */
.table-box{
    background:rgba(255,255,255,0.07);
    backdrop-filter:blur(10px);
    padding:20px;
    border-radius:12px;
    border:1px solid #00f2fe;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

th{ color:#00f2fe; }

.hapus{
    color:red;
    text-decoration:none;
}

.hapus:hover{
    text-decoration:underline;
}

/* ANIMASI */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes gradientBG{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>⚡ ADMIN</h2>
    <a href="admin.php">🏠 Dashboard</a>
    <a href="barang.php">📦 Data Barang</a>
    <a href="tampil_transaksi.php">💰 Transaksi</a>
    <a href="diskon.php">🏷️ Diskon</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <h2>🏷️ Menu Diskon</h2>

    <!-- FORM -->
    <div class="form-box">
        <h3>➕ Tambah Diskon</h3>

        <?php if($pesan): ?>
            <div class="alert <?= strpos($pesan,'berhasil') ? 'success':'error' ?>">
                <?= $pesan ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Diskon" required>
            <input type="number" name="persen" placeholder="Persen (%)" required>
            <button type="submit">Simpan</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <h3>📊 Data Diskon</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Diskon</th>
                <th>Aksi</th>
            </tr>

            <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['persen'] ?>%</td>
                <td>
                    <a class="hapus" href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus data?')">
                        ❌ Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>