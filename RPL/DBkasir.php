<?php
require_once 'koneksi.php';

// proses pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_order'])) {
    // memastikan session id_user ada sebelum melanjutkan
    if (!isset($_SESSION['id_user'])) {
        $_SESSION['pesan_gagal'] = "Sesi login tidak ditemukan. Silakan login kembali.";
        session_write_close();
        header("Location: /RPL/kasir1.php?x=Transaction");
        exit();
    }

    $id_order = $_POST['id_order'];
    $total_harga = $_POST['total_harga'];
    $jumlah_uang = $_POST['jumlah_uang'];
    $kembalian = $_POST['kembalian'];
    $id_user_kasir = $_SESSION['id_user'];

    $stmt_meja_info = mysqli_prepare($koneksi, "SELECT id_meja FROM orders WHERE id_order = ?");
    mysqli_stmt_bind_param($stmt_meja_info, "i", $id_order);
    mysqli_stmt_execute($stmt_meja_info);
    $result_meja_info = mysqli_stmt_get_result($stmt_meja_info);
    $data_meja = mysqli_fetch_assoc($result_meja_info);
    $id_meja = $data_meja['id_meja'];

    mysqli_begin_transaction($koneksi);
    try {
        $stmt_transaksi = mysqli_prepare($koneksi, "INSERT INTO transaksi (id_order, id_user_kasir, total_harga, jumlah_uang, kembalian) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_transaksi, "iiddd", $id_order, $id_user_kasir, $total_harga, $jumlah_uang, $kembalian);
        mysqli_stmt_execute($stmt_transaksi);

        $stmt_order = mysqli_prepare($koneksi, "UPDATE orders SET status_order = 'dibayar' WHERE id_order = ?");
        mysqli_stmt_bind_param($stmt_order, "i", $id_order);
        mysqli_stmt_execute($stmt_order);

        $stmt_meja_update = mysqli_prepare($koneksi, "UPDATE meja SET status = 'tersedia' WHERE id_meja = ?");
        mysqli_stmt_bind_param($stmt_meja_update, "i", $id_meja);
        mysqli_stmt_execute($stmt_meja_update);

        mysqli_commit($koneksi);
        $_SESSION['pesan_sukses'] = "Transaksi berhasil diproses!";
    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION['pesan_gagal'] = "Transaksi gagal: " . $e->getMessage();
    }

    session_write_close();
    header("Location: /RPL/kasir1.php?x=Transaction");
    exit();
}

// ambil data transaksi siap bayar
$query_transaksi = "SELECT o.id_order, o.kode_order, o.tanggal_order, me.nomor_meja, SUM(od.subtotal) as total_harga
                    FROM orders o
                    JOIN order_detail od ON o.id_order = od.id_order
                    JOIN meja me ON o.id_meja = me.id_meja
                    WHERE o.status_order = 'selesai'
                    GROUP BY o.id_order";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
?>