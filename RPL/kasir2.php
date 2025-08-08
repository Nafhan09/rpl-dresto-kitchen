<?php include "DBkasir.php"; ?>

<!-- pembayaran transaksi -->
<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">Transaction</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Meja</th>
                            <th>Tanggal Order</th>
                            <th>Kode Order</th>
                            <th>Total Harga</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result_transaksi)) { ?>
                        <tr>
                            <th><?php echo $no++; ?></th>
                            <td><?php echo $row['nomor_meja']; ?></td>
                            <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal_order'])); ?></td>
                            <td><?php echo $row['kode_order']; ?></td>
                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <button class="btn btn-success btn-sm" type="button" data-bs-toggle="modal"
                                    data-bs-target="#modalBayar" 
                                    data-orderid="<?php echo $row['id_order']; ?>"
                                    data-totalharga="<?php echo $row['total_harga']; ?>">
                                    Bayar
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- modal bayar -->
<div class="modal fade" id="modalBayar" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Pembayaran Transaksi</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/RPL/kasir1.php?x=Transaction">
                <div class="modal-body">
                    <h5>Detail Pesanan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Menu</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="detailPesananBody"></tbody>
                        </table>
                    </div>
                    <hr>
                    <h5>Form Pembayaran</h5>
                    <input type="hidden" name="id_order" id="inputOrderId">
                    <input type="hidden" name="total_harga" id="inputTotalHarga">
                    <div class="d-flex">
                        <div class="form-floating mb-3 me-2 flex-grow-1">
                            <input type="number" class="form-control" id="subTotal" readonly>
                            <label>Total Tagihan</label>
                        </div>
                        <div class="form-floating mb-3 me-2 flex-grow-1">
                            <input type="number" class="form-control" id="jumlahUang" name="jumlah_uang" required>
                            <label>Jumlah Uang</label>
                        </div>
                        <div class="form-floating mb-3 flex-grow-1">
                            <input type="number" class="form-control" id="uangKembalian" name="kembalian" readonly>
                            <label>Uang Kembalian</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-success">Bayar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalBayar = document.getElementById('modalBayar');
        if(modalBayar) {
            modalBayar.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const orderId = button.getAttribute('data-orderid');
                const totalHarga = button.getAttribute('data-totalharga');
                const modal = this;
                modal.querySelector('#inputOrderId').value = orderId;
                modal.querySelector('#inputTotalHarga').value = totalHarga;
                modal.querySelector('#subTotal').value = totalHarga;
                modal.querySelector('#jumlahUang').value = '';
                modal.querySelector('#uangKembalian').value = '';
                const detailBody = modal.querySelector('#detailPesananBody');
                detailBody.innerHTML = '<tr><td colspan="4">Memuat data...</td></tr>';
                fetch(`/RPL/get_order_detail.php?order_id=${orderId}`)
                    .then(response => response.json())
                    .then(data => {
                        let content = '';
                        data.forEach(item => {
                            content += `<tr>
                                <td>${item.nama_menu}</td>
                                <td>${item.nama_kategori}</td>
                                <td>${item.jumlah}</td>
                                <td>${(new Intl.NumberFormat('id-ID').format(item.subtotal))}</td>
                            </tr>`;
                        });
                        detailBody.innerHTML = content;
                    });
            });

            const jumlahUangInput = document.getElementById('jumlahUang');
            const subTotalInput = document.getElementById('subTotal');
            const uangKembalianInput = document.getElementById('uangKembalian');
            jumlahUangInput.addEventListener('keyup', function() {
                const total = parseInt(subTotalInput.value) || 0;
                const bayar = parseInt(this.value) || 0;
                const kembalian = bayar - total;
                uangKembalianInput.value = kembalian >= 0 ? kembalian : '';
            });

            const formPembayaran = modalBayar.querySelector('form');
            formPembayaran.addEventListener('submit', function(e) {
                e.preventDefault();
                const jumlahUang = parseInt(jumlahUangInput.value) || 0;
                const totalTagihan = parseInt(subTotalInput.value) || 0;
                if (jumlahUang < totalTagihan) {
                    Swal.fire('Gagal!', 'Jumlah uang yang dibayarkan kurang.', 'error');
                    return;
                }
                Swal.fire({
                    title: 'Konfirmasi Pembayaran',
                    text: "Apakah Anda yakin ingin memproses transaksi ini?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Bayar!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        }

        <?php
        if (isset($_SESSION['pesan_sukses'])) {
            echo "Swal.fire('Berhasil!', '" . htmlspecialchars($_SESSION['pesan_sukses']) . "', 'success');";
            unset($_SESSION['pesan_sukses']);
        }
        if (isset($_SESSION['pesan_gagal'])) {
            echo "Swal.fire('Gagal!', '" . htmlspecialchars($_SESSION['pesan_gagal']) . "', 'error');";
            unset($_SESSION['pesan_gagal']);
        }
        ?>
    });

     // fungsi update
    setInterval(function() {
        // file pemeriksa
        fetch('/RPL/cek_update2.php')
            .then(response => response.json())
            .then(data => {
                // jika server bilang ada update, refresh halaman
                if (data.update) {
                    location.reload();
                }
            })
            .catch(error => console.error('Error checking for updates:', error));
    }, 5000); // 5000 milidetik = 5 detik
</script>
