<?php
include "koneksi.php";

function hitungDiskon($harga, $diskon) {
    return $harga - ($harga * $diskon / 100);
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}

$total = 0;
$kembalian = 0;
$error = false;

if (isset($_POST['harga'])) {
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $bayar = $_POST['bayar'];

    $total = hitungDiskon($harga, $diskon);
    $kembalian = hitungKembalian($bayar, $total);

    if ($bayar < $total) {
        $error = true;
    } else {
        mysqli_query($conn, "INSERT INTO transaksi VALUES ('', NOW(), '$total', '$bayar', '$kembalian', '1')");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Transaksi</title>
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
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 20px;
    width: 360px;
    text-align: center;
    color: white;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    animation: fadeIn 0.6s ease;
}

/* TITLE */
h2 {
    margin-bottom: 20px;
}

/* STATUS ICON */
.icon {
    font-size: 40px;
    margin-bottom: 10px;
    animation: pop 0.5s ease;
}

.success-icon {
    color: #22c55e;
}

.error-icon {
    color: red;
}

/* TEXT */
.hasil {
    font-size: 16px;
    margin-top: 10px;
    color: #ddd;
}

.highlight {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 10px;
    animation: countUp 0.6s ease;
}

/* BUTTON */
.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: linear-gradient(135deg, #22c55e, #4ade80);
    color: black;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
}

/* ANIMATIONS */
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

@keyframes pop {
    0% { transform: scale(0); }
    100% { transform: scale(1); }
}

@keyframes countUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<div class="card">
    <h2>🧾 Hasil Transaksi</h2>

    <?php if ($error): ?>
        <div class="icon error-icon">❌</div>
        <div class="hasil">Uang tidak cukup!</div>
    <?php else: ?>
        <div class="icon success-icon">✅</div>

        <div class="hasil">Total Bayar</div>
        <div class="highlight">Rp <?= number_format($total, 0, ',', '.') ?></div>

        <div class="hasil">Uang Dibayar</div>
        <div class="highlight">Rp <?= number_format($bayar, 0, ',', '.') ?></div>

        <div class="hasil">Kembalian</div>
        <div class="highlight">Rp <?= number_format($kembalian, 0, ',', '.') ?></div>
    <?php endif; ?>

    <a href="kasir.php" class="btn">← Kembali</a>
</div>

</body>
</html>