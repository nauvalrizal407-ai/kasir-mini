<?php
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
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir</title>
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
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.container {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 20px;
    width: 360px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    animation: fadeIn 0.6s ease;
    color: white;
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
    background: rgba(255,255,255,0.2);
    color: white;
}

input::placeholder {
    color: #ddd;
}

input:focus {
    box-shadow: 0 0 8px #fff;
}

/* TOTAL BOX */
.box {
    background: rgba(255,255,255,0.2);
    padding: 10px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 10px;
}

.total {
    font-size: 20px;
    font-weight: bold;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #ff7e5f, #feb47b);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
}

/* RESULT */
.result {
    margin-top: 10px;
    text-align: center;
    animation: fadeIn 0.5s ease;
}

.error {
    color: #ff4d4d;
}

.success {
    color: #00ffcc;
}

/* LOGOUT */
.logout {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: white;
    text-decoration: none;
}

.logout:hover {
    text-decoration: underline;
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
    <h2>💰 Kasir</h2>

    <form method="POST">
        <input type="number" id="harga" name="harga" placeholder="Harga" required>
        <input type="number" id="diskon" name="diskon" placeholder="Diskon (%)" value="0">

        <div class="box">
            Total: <div class="total" id="total">Rp 0</div>
        </div>

        <input type="number" id="bayar" name="bayar" placeholder="Bayar" required>

        <div class="box">
            Kembalian: <div class="total" id="kembalian">Rp 0</div>
        </div>

        <button type="submit">Proses</button>
    </form>

    <?php if (isset($_POST['harga'])): ?>
        <div class="result">
            <?php if ($error): ?>
                <div class="error">❌ <?= $error ?></div>
            <?php else: ?>
                <div class="success">✅ Transaksi berhasil</div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <a href="logout.php" class="logout">Logout</a>
</div>

<script>
function hitung() {
    let harga = parseFloat(document.getElementById('harga').value) || 0;
    let diskon = parseFloat(document.getElementById('diskon').value) || 0;
    let bayar = parseFloat(document.getElementById('bayar').value) || 0;

    let total = harga - (harga * diskon / 100);
    let kembalian = bayar - total;

    document.getElementById('total').innerText = 
        "Rp " + total.toLocaleString("id-ID");

    document.getElementById('kembalian').innerText = 
        "Rp " + (kembalian > 0 ? kembalian : 0).toLocaleString("id-ID");
}

document.getElementById('harga').addEventListener('input', hitung);
document.getElementById('diskon').addEventListener('input', hitung);
document.getElementById('bayar').addEventListener('input', hitung);
</script>

</body>
</html>