<?php
include "koneksi.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Transaksi</title>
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
    background: linear-gradient(135deg, #141e30, #243b55);
    min-height: 100vh;
    padding: 30px;
    color: white;
}

/* CONTAINER */
.container {
    max-width: 900px;
    margin: auto;
    animation: fadeIn 0.6s ease;
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 10px;
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background: rgba(255,255,255,0.1);
    color: #00f2fe;
}

tr {
    border-bottom: 1px solid rgba(255,255,255,0.1);
    transition: 0.3s;
}

tr:hover {
    background: rgba(255,255,255,0.08);
    transform: scale(1.01);
}

/* EMPTY */
.empty {
    text-align: center;
    padding: 20px;
    color: #ccc;
}

/* BUTTON */
.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: linear-gradient(135deg, #00f2fe, #4facfe);
    color: black;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
}

/* ANIMATION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<div class="container">
    <h2> Data Transaksi</h2>

    <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Total</th>
            </tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id_transaksi DESC");

if (!$data) {
    echo "<tr><td colspan='4'>Query error: " . mysqli_error($conn) . "</td></tr>";
} elseif (mysqli_num_rows($data) == 0) {
    echo "<tr><td colspan='4' class='empty'>📭 Belum ada transaksi</td></tr>";
} else {
    $no = 1;
    while ($d = mysqli_fetch_array($data)) {
?>
            <tr>
                <td><?= $no++; ?></td>
                <td>#<?= $d['id_transaksi']; ?></td>
                <td><?= date('d-m-Y H:i', strtotime($d['tanggal'])); ?></td>
                <td>Rp <?= number_format($d['total'],0,',','.') ?></td>
            </tr>
<?php
    }
}
?>
        </table>
    </div>

    <center>
        <a href="transaksi.php" class="btn">← Kembali ke Kasir</a>
    </center>
</div>

</body>
</html>