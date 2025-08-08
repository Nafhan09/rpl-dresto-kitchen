<!-- Database -->
<?php include "DBpelayan.php"; ?>
<!-- end Database -->

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            Halaman Order
        </div>
        <div class="card-body">
            <!-- Button Tambah order, menu -->
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button class="btn btn-order me-md-2" type="button" data-bs-toggle="modal"
                    data-bs-target="#tambahMenu">Tambah Menu</button>
                <button class="btn btn-order" type="button" data-bs-toggle="modal" data-bs-target="#tambahOrder">Tambah
                    Order</button>
            </div>
            <!-- End -->

            <!-- Modal Untuk Menambahkan Menu Baru -->
            <div class="modal fade" id="tambahMenu" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Menu</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="">
                                <div class="d-flex me-2">
                                    <div class="form-floating mb-3 me-2 col-lg-6">
                                        <input type="text" class="form-control" name="nama_menu" placeholder="Menu"
                                            required>
                                        <label for="floatingInput">Nama Menu</label>
                                    </div>
                                    <div class="form-floating mb-3 col-lg-6">
                                        <input type="number" class="form-control" name="harga" placeholder="Harga"
                                            required>
                                        <label for="floatingInput">Harga</label>
                                    </div>
                                </div>
                                <div class="d-flex me-2">
                                    <div class="form-floating mb-3 me-2 col-lg-6">
                                        <input type="text" class="form-control" name="nama_kategori_baru"
                                            placeholder="Kategori">
                                        <label for="floatingInput">Tambah Kategori Jika Ada</label>
                                    </div>
                                    <div class="form-floating mb-3 col-lg-6">
                                        <select class="form-select" name="id_kategori_lama"
                                            aria-label="Default select example">
                                            <option selected hidden value="">-- Pilih Kategori yang Sudah Ada --
                                            </option>
                                            <?php
                                            // Loop untuk menampilkan kategori dari database
                                            while ($row_kategori = mysqli_fetch_assoc($result_kategori)) {
                                                echo "<option value='" . $row_kategori['id_kategori'] . "'>" . $row_kategori['nama_kategori'] . "</option>";
                                            }
                                            ?>
                                        </select>
                                        <label for="floatingInput">Pilih Kategori</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Keluar</button>
                                    <button type="submit" class="btn btn-order" name="simpan_menu">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Modal -->

            <!-- Modal Tambah Order -->
            <div class="modal fade" id="tambahOrder" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Order</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <form method="POST" action="">
                                <div class="d-flex me-3">
                                    <div class="form-floating mb-3 me-2 col-lg-6">
                                        <input type="text" class="form-control" value="<?php echo $kode_order; ?>"
                                            readonly>
                                        <label>Kode Order</label>
                                    </div>
                                    <div class="form-floating mb-3 me-2 col-lg-3">
                                        <select class="form-select" name="meja" <?php echo (!empty($_SESSION['id_meja_order'])) ? 'disabled' : 'required'; ?>>
                                            <option selected hidden value="">-- Pilih Meja --</option>
                                            <?php
                                            $meja_tersedia = mysqli_query($koneksi, "SELECT * FROM meja WHERE status='tersedia'");
                                            while ($row = mysqli_fetch_assoc($meja_tersedia)) {
                                                $selected = (isset($_SESSION['id_meja_order']) && $_SESSION['id_meja_order'] == $row['id_meja']) ? 'selected' : '';
                                                echo "<option value='{$row['id_meja']}' $selected>{$row['nomor_meja']}</option>";
                                            }
                                            ?>
                                        </select>
                                        <?php if (!empty($_SESSION['id_meja_order'])) { ?>
                                            <input type="hidden" name="meja"
                                                value="<?php echo $_SESSION['id_meja_order']; ?>">
                                        <?php } ?>
                                        <label>Pilih Meja</label>
                                    </div>
                                    <div class="form-floating mb-3 col-lg-3">
                                        <select class="form-select" id="pilihKategori" required>
                                            <option selected hidden value="">-- Pilih Kategori --</option>
                                            <?php
                                            // Pastikan loop ini menggunakan variabel yang benar dari atas
                                            while ($row = mysqli_fetch_assoc($semua_kategori)) {
                                                echo "<option value='{$row['id_kategori']}'>{$row['nama_kategori']}</option>";
                                            }
                                            ?>
                                        </select>
                                        <label>Pilih Kategori</label>
                                    </div>
                                </div>
                                <div class="d-flex me-2">
                                    <div class="form-floating mb-3 me-2 col-lg-6">
                                        <select class="form-select" id="pilihMenu" name="menu" required>
                                            <option selected hidden value="">-- Pilih Kategori Terlebih Dahulu --
                                            </option>
                                        </select>
                                        <label>Pilih Menu</label>
                                    </div>
                                    <div class="form-floating mb-3 col-lg-6">
                                        <input type="number" class="form-control" name="jumlah_porsi"
                                            placeholder="Jumlah Porsi" required>
                                        <label>Jumlah Porsi</label>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-order" name="tambah_ke_keranjang">Tambah
                                        Pesanan</button>
                                </div>
                            </form>
                        </div>

                        <div class="modal-body">
                            <?php if (!empty($_SESSION['keranjang_order'])) { ?>
                                <hr>
                                <h5>Keranjang Pesanan</h5>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Kode Order</th>
                                                <th>No Meja</th>
                                                <th>Nama Menu</th>
                                                <th>Kategori</th>
                                                <th>Jumlah</th>
                                                <th>Total Harga</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($_SESSION['keranjang_order'] as $key => $item) { ?>
                                                <tr>
                                                    <td><?php echo $kode_order; ?></td>
                                                    <td><?php echo mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nomor_meja FROM meja WHERE id_meja=" . $_SESSION['id_meja_order']))['nomor_meja']; ?>
                                                    </td>
                                                    <td><?php echo $item['nama_menu']; ?></td>
                                                    <td><?php echo $item['nama_kategori']; ?></td>
                                                    <td><?php echo $item['jumlah']; ?></td>
                                                    <td>Rp <?php echo number_format($item['total'], 0, ',', '.'); ?></td>
                                                    <td class="text-center">
                                                        <form method="POST" action="" class="d-inline">
                                                            <input type="hidden" name="index_item" value="<?php echo $key; ?>">
                                                            <button type="submit" name="hapus_item_dari_keranjang"
                                                                class="btn btn-danger btn-sm">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keluar</button>

                            <form method="POST" action="" class="me-auto">
                                <button type="submit" class="btn btn-danger" name="hapus_seluruh_pesanan">Hapus
                                    Pesanan</button>
                            </form>

                            <form method="POST" action="" id="formBuatPesanan">
                                <input type="hidden" name="buat_pesanan" value="1">
                                <button type="button" id="btnBuatPesanan" class="btn btn-order">Buat Pesanan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Modal -->

            <br>
            <!-- Tabel Menu -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="text-nowrap">
                            <th scope="col">No</th>
                            <th scope="col">Nama Menu</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Harga</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Mengambil semua kategori sekali untuk efisiensi
                        $semua_kategori_list = [];
                        $result_kategori_all = mysqli_query($koneksi, "SELECT * FROM kategori_menu");
                        while ($kat = mysqli_fetch_assoc($result_kategori_all)) {
                            $semua_kategori_list[] = $kat;
                        }

                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <th scope="row"><?php echo $no++; ?></th>
                                <td><?php echo $row['nama_menu']; ?></td>
                                <td><?php echo $row['nama_kategori']; ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <div class="d-grid gap-2 d-md-block">
                                        <button class="btn btn-warning btn-sm" type="button" data-bs-toggle="modal"
                                            data-bs-target="#editMenu<?php echo $row['id_menu']; ?>">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" type="button" data-bs-toggle="modal"
                                            data-bs-target="#hapusMenu<?php echo $row['id_menu']; ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editMenu<?php echo $row['id_menu']; ?>" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Menu</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="">
                                                <input type="hidden" name="id_menu" value="<?php echo $row['id_menu']; ?>">
                                                <div class="d-flex me-2">
                                                    <div class="form-floating mb-3 me-2 col-lg-6">
                                                        <input type="text" class="form-control" name="nama_menu"
                                                            placeholder="Menu" value="<?php echo $row['nama_menu']; ?>"
                                                            required>
                                                        <label>Nama Menu</label>
                                                    </div>
                                                    <div class="form-floating mb-3 col-lg-6">
                                                        <input type="number" class="form-control" name="harga"
                                                            placeholder="Harga" value="<?php echo $row['harga']; ?>"
                                                            required>
                                                        <label>Harga</label>
                                                    </div>
                                                </div>
                                                <div class="d-flex me-2">
                                                    <div class="form-floating mb-3 col-lg-12">
                                                        <select class="form-select" name="id_kategori" required>
                                                            <option selected hidden value="">-- Pilih Kategori --</option>
                                                            <?php
                                                            foreach ($semua_kategori_list as $kategori) {
                                                                $selected = ($kategori['nama_kategori'] == $row['nama_kategori']) ? 'selected' : '';
                                                                echo "<option value='{$kategori['id_kategori']}' $selected>{$kategori['nama_kategori']}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                        <label>Pilih Kategori</label>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Keluar</button>
                                                    <button type="submit" class="btn btn-order" name="edit_menu">Simpan
                                                        Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="hapusMenu<?php echo $row['id_menu']; ?>" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Hapus Menu</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin menghapus menu
                                                "<b><?php echo $row['nama_menu']; ?></b>"?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <form method="POST" action="">
                                                <input type="hidden" name="id_menu" value="<?php echo $row['id_menu']; ?>">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger" name="hapus_menu">Ya,
                                                    Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- End Tabel -->
        </div>
    </div>
    <?php
    // cek apakah ada session dengan nama 'pesan_sukses'
    if (isset($_SESSION['pesan_sukses'])) {
        // jika ada, tampilkan pop-up SweetAlert
        echo "<script>
            Swal.fire({
                title: 'Berhasil!',
                text: '" . $_SESSION['pesan_sukses'] . "',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>";

        // hapus session setelah pop-up ditampilkan agar tidak muncul lagi
        unset($_SESSION['pesan_sukses']);
    }
    ?>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        // untuk dependent dropdown
        const kategoriSelect = document.getElementById('pilihKategori');
        const menuSelect = document.getElementById('pilihMenu');

        kategoriSelect.addEventListener('change', function () {
            const kategoriId = this.value;
            menuSelect.innerHTML = '<option selected hidden value="">-- Memuat Menu --</option>';

            if (kategoriId) {
                fetch(`/RPL/get_menu.php?kategori_id=${kategoriId}`)
                    .then(response => response.json())
                    .then(data => {
                        menuSelect.innerHTML = '<option selected hidden value="">-- Pilih Menu --</option>';
                        data.forEach(menu => {
                            const option = document.createElement('option');
                            option.value = menu.id_menu;
                            option.textContent = menu.nama_menu;
                            menuSelect.appendChild(option);
                        });
                    });
            }
        });

        // simpan nilai meja saat dipilih agar tidak hilang saat Tambah Pesanan
        const mejaSelect = document.querySelector('select[name="meja"]');
        const hiddenMejaInput = document.querySelector('#formBuatPesanan input[name="meja"]');
        mejaSelect.addEventListener('change', function () {
            hiddenMejaInput.value = this.value;
        });

        // SweetAlert untuk konfirmasi Buat Pesanan
        const btnBuatPesanan = document.getElementById('btnBuatPesanan');
        const formBuatPesanan = document.getElementById('formBuatPesanan');

        btnBuatPesanan.addEventListener('click', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Pesanan',
                text: "Apakah Anda yakin ingin membuat pesanan ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Buat Pesanan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    formBuatPesanan.submit();
                }
            })
        });

        // membuka modal dan menampilkan pop-up dari PHP
        <?php
        if (isset($_SESSION['buka_modal_order']) && $_SESSION['buka_modal_order']) {
            echo "const modalOrder = new bootstrap.Modal(document.getElementById('tambahOrder')); modalOrder.show();";
            unset($_SESSION['buka_modal_order']);
        }
        if (isset($_SESSION['pesan_sukses'])) {
            echo "Swal.fire('Berhasil!', '" . $_SESSION['pesan_sukses'] . "', 'success');";
            unset($_SESSION['pesan_sukses']);
        }
        if (isset($_SESSION['pesan_gagal'])) {
            echo "Swal.fire('Gagal!', '" . $_SESSION['pesan_gagal'] . "', 'error');";
            unset($_SESSION['pesan_gagal']);
        }
        ?>
    });
</script>