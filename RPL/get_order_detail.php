<?php
require_once 'koneksi.php';

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    
    $query = mysqli_prepare($koneksi, 
        "SELECT od.*, m.nama_menu, k.nama_kategori 
         FROM order_detail od 
         JOIN menu m ON od.id_menu = m.id_menu 
         JOIN kategori_menu k ON m.id_kategori = k.id_kategori 
         WHERE od.id_order = ?");
    mysqli_stmt_bind_param($query, "i", $order_id);
    mysqli_stmt_execute($query);
    $result = mysqli_stmt_get_result($query);
    
    $detail_list = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $detail_list[] = $row;
    }
    
    header('Content-Type: application/json');
    echo json_encode($detail_list);
}
?>