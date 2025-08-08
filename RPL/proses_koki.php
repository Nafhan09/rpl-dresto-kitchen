<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['last_koki_update'] = time();
    $id_detail = $_POST['id_detail'];
    $action = $_POST['action'];
    $id_order = $_POST['id_order'];

    $new_status = '';
    if ($action == 'terima') {
        $new_status = 'disiapkan';
    } elseif ($action == 'siapkan') {
        $new_status = 'selesai';
    }

    if (!empty($new_status)) {
        $sql = "UPDATE order_detail SET status_pesanan = ?";

        // jika status diubah menjadi 'selesai', set flag notifikasi
        if ($new_status == 'selesai') {
            $sql .= ", notif_pelayan_dikirim = 0"; // menandai item ini siap dinotifikasikan
        }

        $sql .= " WHERE id_detail = ?";

        $stmt_update = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt_update, "si", $new_status, $id_detail);
        mysqli_stmt_execute($stmt_update);
    }
    
    // memeriksa apakah seluruh pesanan sudah selesai
    if ($action == 'siapkan') {
        $stmt_check = mysqli_prepare($koneksi, "SELECT COUNT(*) as total FROM order_detail WHERE id_order = ? AND status_pesanan != 'selesai'");
        mysqli_stmt_bind_param($stmt_check, "i", $id_order);
        mysqli_stmt_execute($stmt_check);
        $result_check = mysqli_stmt_get_result($stmt_check);
        $row_check = mysqli_fetch_assoc($result_check);

        if ($row_check['total'] == 0) {
            // iika tidak ada item lagi yang belum selesai, update status order utama
            $stmt_order = mysqli_prepare($koneksi, "UPDATE orders SET status_order = 'selesai' WHERE id_order = ?");
            mysqli_stmt_bind_param($stmt_order, "i", $id_order);
            mysqli_stmt_execute($stmt_order);
        }
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>