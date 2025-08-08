<?php
require_once 'koneksi.php';
// ambil semua item pesanan yang statusnya diterima atau disiapkan
$query = "SELECT od.*, o.kode_order, m.nama_menu, me.nomor_meja, o.tanggal_order
          FROM order_detail od
          JOIN orders o ON od.id_order = o.id_order
          JOIN menu m ON od.id_menu = m.id_menu
          JOIN meja me ON o.id_meja = me.id_meja
          WHERE od.status_pesanan IN ('diterima', 'disiapkan')";
$result = mysqli_query($koneksi, $query);
?>