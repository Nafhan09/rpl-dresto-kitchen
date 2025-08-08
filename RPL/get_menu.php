<?php
require_once 'koneksi.php';

if (isset($_GET['kategori_id'])) {
    $kategori_id = $_GET['kategori_id'];
    
    $query = mysqli_prepare($koneksi, "SELECT id_menu, nama_menu FROM menu WHERE id_kategori = ?");
    mysqli_stmt_bind_param($query, "i", $kategori_id);
    mysqli_stmt_execute($query);
    $result = mysqli_stmt_get_result($query);
    
    $menu_list = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $menu_list[] = $row;
    }
    
    header('Content-Type: application/json');
    echo json_encode($menu_list);
}
?>