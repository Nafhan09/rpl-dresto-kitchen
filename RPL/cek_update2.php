<?php
require_once 'koneksi.php';
session_start();

// Ambil waktu terakhir pelayan mengecek
$last_check_time = isset($_SESSION['last_check']) ? $_SESSION['last_check'] : 0;

// Cek apakah ada order yang di-update setelah waktu tersebut
$query = mysqli_prepare($koneksi, "SELECT id_detail FROM order_detail WHERE updated_at > FROM_UNIXTIME(?)");
mysqli_stmt_bind_param($query, "i", $last_check_time);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

$response = ['update' => false];
if (mysqli_num_rows($result) > 0) {
    // Jika ada update, kirim sinyal 'true'
    $response['update'] = true;
}

// Update waktu terakhir mengecek ke waktu sekarang
$_SESSION['last_check'] = time();

header('Content-Type: application/json');
echo json_encode($response);
?>