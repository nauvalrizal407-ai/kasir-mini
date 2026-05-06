<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Kasir</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Consolas', monospace;
}

body {
    height: 100vh;
    background: #001a4d;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Box utama */
.login-box {
    width: 350px;
    padding: 30px;
    background: #111827;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    border: 1px solid rgb(255, 255, 255);
}

/* Judul */
.login-box h2 {
    text-align: center;
    color: rgb(255, 255, 255);
    margin-bottom: 20px;
}

/* Input */
.input-box {
    margin-bottom: 15px;
}

.input-box input {
    width: 100%;
    padding: 10px;
    background: #ffffff;
    border: 1px solid rgb(255, 255, 255);
    color: #001a4d(255, 255, 255);
    border-radius: 6px;
    outline: none;
}

.input-box input::placeholder {
    color: #001a4d(255, 255, 255);
    opacity: 0.5;
}

/* Tombol */
button {
    width: 100%;
    padding: 10px;
    background: #001a4d(71, 60, 60);
    border: none;
    border-radius: 6px;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #ffffff;
}

/* Footer */
.footer {
    margin-top: 15px;
    text-align: center;
    color: rgb(255, 255, 255);
    font-size: 12px;
    opacity: 0.7;
}
</style>

</head>
<body>

<div class="login-box">
    <h2> LOGIN SYSTEM</h2>

    <form method="POST" action="proses_login.php">
        <div class="input-box">
            <input type="text" name="username" placeholder="USERNAME" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="PASSWORD" required>
        </div>

        <button type="submit">ACCESS</button>
    </form>

    <div class="footer">
        SYSTEM KASIR v1.0
    </div>
</div>

</body>
</html>