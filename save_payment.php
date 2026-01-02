<?php

include 'functions.php';

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['cart'])) {
    $carts = $data['cart'];

    date_default_timezone_set('Asia/Jakarta');


    
    $now = date("Y-m-d H:i:s");


    foreach ($carts as $cart) {
        $name = $cart['name'];
        $price = $cart['price'];
        $quantity = $cart['quantity'];
        $total = $cart['total'];
        $menu_id = $cart['menu_id'];

        $selectMenu = "SELECT menu.*, stock.jumlah AS stok_tersedia, stock.ID AS stock_id FROM menu JOIN stock ON menu.stock_id = stock.id WHERE menu.ID = '$menu_id';";
        $result = mysqli_query($conn, $selectMenu);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $stock_id = $row['stock_id'];
            
            $updateStock = "UPDATE stock SET jumlah = jumlah - $quantity WHERE ID = '$stock_id'";
            if (mysqli_query($conn, $updateStock)) {
                $query = "INSERT INTO penjualan (ID, tanggal, nama, jumlah, harga, total, menu_id) VALUES (NULL, '$now', '$name', '$quantity', '$price', '$total', '$menu_id')";
                mysqli_query($conn, $query) or die(mysqli_error($conn));
            } else {
                die(mysqli_error($conn));
            }
        } else {
            die(mysqli_error($conn));
        }
        // mysqli_query($conn, $query) or die(mysqli_error($conn));

    }

    echo json_encode([
        'status' => true,
        'message' => 'Successfully saved',
    ]);
} else {
    echo json_encode([
        'status' => false,
        'message' => 'Failed to save'
    ]);
}
?>
