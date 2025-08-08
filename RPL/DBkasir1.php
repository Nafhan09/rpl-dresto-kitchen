<?php
require_once 'koneksi.php';

// ambil data untuk pendapatan dan jumlah transaksi bulan ini
$bulan_ini = date('m');
$tahun_ini = date('Y');

$query_pendapatan = mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi WHERE MONTH(tanggal_bayar) = $bulan_ini AND YEAR(tanggal_bayar) = $tahun_ini");
$data_pendapatan = mysqli_fetch_assoc($query_pendapatan);
$pendapatan_bulan_ini = $data_pendapatan['total'] ? $data_pendapatan['total'] : 0;

$query_jumlah_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE MONTH(tanggal_bayar) = $bulan_ini AND YEAR(tanggal_bayar) = $tahun_ini");
$data_jumlah_transaksi = mysqli_fetch_assoc($query_jumlah_transaksi);
$transaksi_bulan_ini = $data_jumlah_transaksi['total'];


// ambil riwayat transaksi dari tabel transaksi untuk bulan ini
$query_history = "SELECT t.id_transaksi, t.total_harga, o.kode_order, o.tanggal_order, m.nomor_meja, t.tanggal_bayar
                  FROM transaksi t
                  JOIN orders o ON t.id_order = o.id_order
                  JOIN meja m ON o.id_meja = m.id_meja
                  WHERE MONTH(t.tanggal_bayar) = $bulan_ini AND YEAR(t.tanggal_bayar) = $tahun_ini
                  ORDER BY t.tanggal_bayar DESC";
$result_history = mysqli_query($koneksi, $query_history);
?>