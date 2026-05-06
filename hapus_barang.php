<?php
include "koneksi.php";

if (!isset($_GET['id']) || $_GET['id'] == '') {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

// 🔥 SESUAI DATABASE KAMU (pakai id, bukan id_barang)
$query = mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");

if ($query) {
    header("Location: tampil_barang.php");
    exit;
} else {
    echo "Gagal hapus: " . mysqli_error($conn);
}
?>