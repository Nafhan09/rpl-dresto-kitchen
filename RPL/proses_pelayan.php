<?php
// -------------------------------------------------------------<< Tambah Menu >>-----------------------------------------------------------
if (isset($_POST['simpan_menu'])) {
    $nama_menu = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $nama_kategori_baru = $_POST['nama_kategori_baru'];
    $id_kategori_lama = $_POST['id_kategori_lama'];
    $id_kategori = 0;

    if (!empty($nama_kategori_baru)) {
        // cek apakah kategori baru ada di database
        $stmt_cek_kategori = mysqli_prepare($koneksi, "SELECT id_kategori FROM kategori_menu WHERE nama_kategori = ?");
        mysqli_stmt_bind_param($stmt_cek_kategori, "s", $nama_kategori_baru);
        mysqli_stmt_execute($stmt_cek_kategori);
        $result_cek = mysqli_stmt_get_result($stmt_cek_kategori);

        if (mysqli_num_rows($result_cek) > 0) {
            // jika ada pakai id yg ada
            $data_kategori = mysqli_fetch_assoc($result_cek);
            $id_kategori = $data_kategori['id_kategori'];
        } else {
            // jika belum masukan kategori baru 
            $stmt_insert_kategori = mysqli_prepare($koneksi, "INSERT INTO kategori_menu (nama_kategori) VALUES (?)");
            mysqli_stmt_bind_param($stmt_insert_kategori, "s", $nama_kategori_baru);
            mysqli_stmt_execute($stmt_insert_kategori);
            $id_kategori = mysqli_insert_id($koneksi); 
        }
    } else {        
        $id_kategori = $id_kategori_lama;
    }

    // memasukan menu baru
    if ($id_kategori != 0) {
        $stmt_insert_menu = mysqli_prepare($koneksi, "INSERT INTO menu (nama_menu, harga, id_kategori) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt_insert_menu, "sdi", $nama_menu, $harga, $id_kategori);
        if (mysqli_stmt_execute($stmt_insert_menu)) {
            // pesan sukses
            $_SESSION['pesan_sukses'] = "Menu telah berhasil ditambahkan!";

            // refresh halaman
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit();
        } else {
            echo "Gagal menyimpan menu.";
        }
    } else {
        echo "Kategori tidak valid.";
    }
}
// << End Tambah MEnu >>

// menggabungkan tabel menu dan kategori_menu
$query = "SELECT menu.id_menu, menu.nama_menu, menu.harga, kategori_menu.nama_kategori 
          FROM menu 
          LEFT JOIN kategori_menu ON menu.id_kategori = kategori_menu.id_kategori";
$result = mysqli_query($koneksi, $query);

// kategori dromdown
$query_kategori = "SELECT * FROM kategori_menu";
$result_kategori = mysqli_query($koneksi, $query_kategori);

// -------------------------------------------------------------<< Edit Menu >>-----------------------------------------------------------
if (isset($_POST['edit_menu'])) {
    $id_menu = $_POST['id_menu'];
    $nama_menu = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $id_kategori = $_POST['id_kategori']; // Ambil id kategori

    $stmt_update_menu = mysqli_prepare($koneksi, "UPDATE menu SET nama_menu=?, harga=?, id_kategori=? WHERE id_menu=?");
    mysqli_stmt_bind_param($stmt_update_menu, "sdii", $nama_menu, $harga, $id_kategori, $id_menu);

    if (mysqli_stmt_execute($stmt_update_menu)) {
        $_SESSION['pesan_sukses'] = "Menu berhasil diubah!";
    } else {
        $_SESSION['pesan_gagal'] = "Gagal mengubah menu.";
    }
    // refresh halaman
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}

// -------------------------------------------------------------<< Hapus Menu >>----------------------------------------------------------
if (isset($_POST['hapus_menu'])) {
    $id_menu = $_POST['id_menu'];

    $stmt_delete_menu = mysqli_prepare($koneksi, "DELETE FROM menu WHERE id_menu=?");
    mysqli_stmt_bind_param($stmt_delete_menu, "i", $id_menu);

    if (mysqli_stmt_execute($stmt_delete_menu)) {
        $_SESSION['pesan_sukses'] = "Menu berhasil dihapus!";
    } else {
        $_SESSION['pesan_gagal'] = "Gagal menghapus menu.";
    }
    // refresh halaman
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}


// ----------------------------------------------<< Tambah Order >>---------------------------------------------------------
// inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang_order'])) {
    $_SESSION['keranjang_order'] = [];
}

// generate Kode Order jika belum ada di session
if (!isset($_SESSION['kode_order_aktif'])) {
    $_SESSION['kode_order_aktif'] = "OR" . date("YmdHis");
}
$kode_order = $_SESSION['kode_order_aktif'];


// proses tambah order
if (isset($_POST['tambah_ke_keranjang'])) {
    $id_meja = $_POST['meja'];
    $id_menu = $_POST['menu'];
    $jumlah = $_POST['jumlah_porsi'];

    if (!isset($_SESSION['id_meja_order'])) {
        $_SESSION['id_meja_order'] = $id_meja;
    }

    $query_menu = mysqli_prepare($koneksi, "SELECT menu.*, kategori_menu.nama_kategori FROM menu LEFT JOIN kategori_menu ON menu.id_kategori = kategori_menu.id_kategori WHERE id_menu = ?");
    mysqli_stmt_bind_param($query_menu, "i", $id_menu);
    mysqli_stmt_execute($query_menu);
    $result_menu = mysqli_stmt_get_result($query_menu);
    $detail_menu = mysqli_fetch_assoc($result_menu);

    if ($detail_menu) {
        $_SESSION['keranjang_order'][] = [
            'id_menu' => $id_menu,
            'nama_menu' => $detail_menu['nama_menu'],
            'nama_kategori' => $detail_menu['nama_kategori'],
            'harga' => $detail_menu['harga'],
            'jumlah' => $jumlah,
            'total' => $detail_menu['harga'] * $jumlah
        ];
    }
    $_SESSION['buka_modal_order'] = true;
    header("Location: " . $_SERVER['PHP_SELF'] . "?x=Order");
    exit();
}

// proses hapus order
if (isset($_POST['hapus_item_dari_keranjang'])) {
    $index_to_delete = $_POST['index_item'];
    
    // hapus item dari array session berdasarkan index-nya
    unset($_SESSION['keranjang_order'][$index_to_delete]);
    
    // susun ulang index array agar tidak ada yang kosong
    $_SESSION['keranjang_order'] = array_values($_SESSION['keranjang_order']);

    // set flag untuk membuka modal lagi setelah refresh
    $_SESSION['buka_modal_order'] = true;
    header("Location: " . $_SERVER['PHP_SELF'] . "?x=Order");
    exit();
}

// prosesn hapus seluruh orderan
if (isset($_POST['hapus_seluruh_pesanan'])) {
    unset($_SESSION['keranjang_order']);
    unset($_SESSION['id_meja_order']);
    unset($_SESSION['kode_order_aktif']);

    $_SESSION['buka_modal_order'] = true;
    header("Location: " . $_SERVER['PHP_SELF'] . "?x=Order");
    exit();
}


// proses simpan order ke database
if (isset($_POST['buat_pesanan'])) {
    $id_meja = $_SESSION['id_meja_order'];
    $id_user_pelayan = $_SESSION['id_user']; 

    mysqli_begin_transaction($koneksi); 
    try {
        $stmt_order = mysqli_prepare($koneksi, "INSERT INTO orders (kode_order, id_meja, id_user_pelayan, status_order) VALUES (?, ?, ?, 'dipesan')");
        mysqli_stmt_bind_param($stmt_order, "sii", $kode_order, $id_meja, $id_user_pelayan);
        mysqli_stmt_execute($stmt_order);
        $id_order_baru = mysqli_insert_id($koneksi);

        foreach ($_SESSION['keranjang_order'] as $item) {
            $stmt_detail = mysqli_prepare($koneksi, "INSERT INTO order_detail (id_order, id_menu, jumlah, subtotal, status_pesanan) VALUES (?, ?, ?, ?, 'diterima')");
            mysqli_stmt_bind_param($stmt_detail, "iiid", $id_order_baru, $item['id_menu'], $item['jumlah'], $item['total']);
            mysqli_stmt_execute($stmt_detail);
        }
        
        $stmt_meja = mysqli_prepare($koneksi, "UPDATE meja SET status='tidak tersedia' WHERE id_meja=?");
        mysqli_stmt_bind_param($stmt_meja, "i", $id_meja);
        mysqli_stmt_execute($stmt_meja);

        mysqli_commit($koneksi); 
        unset($_SESSION['keranjang_order']);
        unset($_SESSION['kode_order_aktif']);
        unset($_SESSION['id_meja_order']);        
        $_SESSION['pesan_sukses'] = "Pesanan dengan kode $kode_order telah berhasil dibuat!";
        
    } catch (mysqli_sql_exception $exception) {
        mysqli_rollback($koneksi); 
        $_SESSION['pesan_gagal'] = "Terjadi kesalahan, pesanan gagal dibuat.";
    }
    header("Location: " . $_SERVER['PHP_SELF'] . "?x=Order");
    exit();
}
?>