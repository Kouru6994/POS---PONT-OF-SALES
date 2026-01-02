<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['cartData']) || empty($_POST['total'])) {
        die("Error: Data tidak lengkap!");
    }

    $cartData = json_decode($_POST['cartData'], true);
    if (!is_array($cartData)) {
        die("Error: Data cart tidak valid!");
    }

    $total = (float) $_POST['total'];
    $tanggal = date('Y-m-d H:i:s');

    foreach ($cartData as $item) {
        $menu_id = mysqli_real_escape_string($conn, $item['menu_id']);
        $nama = mysqli_real_escape_string($conn, $item['nama']);
        $jumlah = (int) $item['jumlah'];
        $harga = (float) $item['harga'];
        $total_item = (float) $item['total'];

        $query = "INSERT INTO penjualan (tanggal, nama, jumlah, harga, total, menu_id) 
                  VALUES ('$tanggal', '$nama', '$jumlah', '$harga', '$total_item', '$menu_id')";
        if (!mysqli_query($conn, $query)) {
            die("Error: " . mysqli_error($conn)); // Debug jika query gagal
        }
    }

    header("Location: form.php?status=success");
    exit;
}
?>      