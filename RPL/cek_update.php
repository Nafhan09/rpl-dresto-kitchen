<?php
session_start();
require_once 'koneksi.php';

header('Content-Type: application/json');

$response = [
    'notifications' => [],
    'force_refresh' => false
];

// Cek notifikasi pesanan selesai
$query_notif = "SELECT od.id_detail, me.nomor_meja FROM order_detail od JOIN orders o ON od.id_order = o.id_order JOIN meja me ON o.id_meja = me.id_meja WHERE od.status_pesanan = 'selesai' AND od.notif_pelayan_dikirim = 0";
$result_notif = mysqli_query($koneksi, $query_notif);

if (mysqli_num_rows($result_notif) > 0) {
    $notifications_data = [];
    $ids_to_update = [];
    while ($row = mysqli_fetch_assoc($result_notif)) {
        $notifications_data[] = $row;
        $ids_to_update[] = $row['id_detail'];
    }
    $response['notifications'] = $notifications_data;

    // Tandai notifikasi sebagai sudah terkirim
    $id_list = implode(',', $ids_to_update);
    mysqli_query($koneksi, "UPDATE order_detail SET notif_pelayan_dikirim = 1 WHERE id_detail IN ($id_list)");
}

// Cek update dari koki 
if (empty($response['notifications'])) {
    $last_koki_update = isset($_SESSION['last_koki_update']) ? $_SESSION['last_koki_update'] : 0;
    $client_last_check = isset($_GET['timestamp']) ? (int)$_GET['timestamp'] : 0;

    if ($last_koki_update > $client_last_check) {
        $response['force_refresh'] = true;
    }
}

echo json_encode($response);
?>