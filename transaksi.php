<?php
include "koneksi.php";

$total = 0;
$kembalian = 0;
$error = "";

if (isset($_POST['harga'])) {
    $harga   = $_POST['harga'];
    $diskon  = $_POST['diskon'];
    $bayar   = $_POST['bayar'];

    $total = $harga - ($harga * $diskon / 100);
    $kembalian = $bayar - $total;

    if ($bayar < $total) {
        $error = "Uang tidak cukup!";
    } else {
        mysqli_query($conn, 
            "INSERT INTO transaksi VALUES ('', NOW(), '$total', '$bayar', '$kembalian', '1')"
        );
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Kasir</title>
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
    height: 100vh;
    background: linear-gradient(135deg, #001a4d, #002c6e);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.card {
    background: #003399(255,255,255,0.08);
    backdrop-filter: blur(12px);
    padding: 30px;
    width: 380px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.5);
    color: white;
    animation: fadeIn 0.6s ease;
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* INPUT */
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.1);
    color: white;
    transition: 0.3s;
}

input:focus {
    box-shadow: 0 0 8px #ffffff;
}

/* TOTAL BOX */
.total-box {
    background: rgba(255,255,255,0.1);
    padding: 10px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 15px;
}

.total {
    font-size: 22px;
    font-weight: bold;
    color: #00f2fe;
    animation: pop 0.4s ease;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #00f2fe, #4facfe);
    color: black;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 10px #00f2fe;
}

/* RESULT */
.result {
    margin-top: 15px;
    padding: 12px;
    border-radius: 10px;
    text-align: center;
    animation: fadeIn 0.5s ease;
}

.success {
    color: #22c55e;
    font-weight: bold;
}

.error {
    color: #ef4444;
    font-weight: bold;
}

/* ANIMASI */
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
    from {
        transform: scale(0.8);
    }
    to {
        transform: scale(1);
    }
}
</style>
</head>
<body>

<div class="card">
    <h2> Transaksi</h2>

    <form method="POST">
        <input type="number" id="harga" name="harga" placeholder="Harga" required>
        <input type="number" id="diskon" name="diskon" placeholder="Diskon (%)" value="0">

        <div class="total-box">
            Total: <div class="total" id="total">Rp 0</div>
        </div>

        <input type="number" name="bayar" placeholder="Bayar" required>

        <button type="submit">Proses Transaksi</button>
    </form>

    <?php if (isset($_POST['harga'])): ?>
        <div class="result">
            <?php if ($error): ?>
                <div class="error">❌ <?= $error ?></div>
            <?php else: ?>
                <div class="success">✅ Transaksi Berhasil</div>
                <p>Total: Rp <?= number_format($total,0,',','.') ?></p>
                <p>Kembalian: Rp <?= number_format($kembalian,0,',','.') ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<script>
function hitungTotal() {
    let harga = document.getElementById('harga').value || 0;
    let diskon = document.getElementById('diskon').value || 0;

    let total = harga - (harga * diskon / 100);

    document.getElementById('total').innerText = 
        "Rp " + total.toLocaleString("id-ID");
}

document.getElementById('harga').addEventListener('input', hitungTotal);
document.getElementById('diskon').addEventListener('input', hitungTotal);
</script>

</body>
</html>