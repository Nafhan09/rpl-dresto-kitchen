<?php
// inisialisasi keranjang dan generate kode order
if (!isset($_SESSION['keranjang_order'])) {
    $_SESSION['keranjang_order'] = [];
}
if (!isset($_SESSION['kode_order_aktif'])) {
    $_SESSION['kode_order_aktif'] = "OR" . date("YmdHis");
}
$kode_order = $_SESSION['kode_order_aktif'];

// menampilkan daftar menu di halaman Order
$query = "SELECT menu.id_menu, menu.nama_menu, menu.harga, kategori_menu.nama_kategori 
          FROM menu 
          LEFT JOIN kategori_menu ON menu.id_kategori = kategori_menu.id_kategori";
$result = mysqli_query($koneksi, $query);

// menampilkan isi dropdown kategori di modal Tambah Menu
$query_kategori = "SELECT * FROM kategori_menu";
$result_kategori = mysqli_query($koneksi, $query_kategori);

// menampilkan isi dropdown meja dan kategori di modal Tambah Order
$meja_tersedia = mysqli_query($koneksi, "SELECT * FROM meja WHERE status='tersedia'");
$semua_kategori = mysqli_query($koneksi, "SELECT * FROM kategori_menu");
?>