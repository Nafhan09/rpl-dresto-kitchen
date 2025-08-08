<!-- Database -->
 <?php include "DBpelayan1.php"; ?>
<!-- end Database -->

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            Status Pesanan
        </div>
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">No Meja</th>
                        <th scope="col">Tanggal Order</th>
                        <th scope="col">Kode Order</th>
                        <th scope="col">Nama Menu</th>
                        <th scope="col" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nomor_meja']; ?></td>
                        <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal_order'])); ?></td>
                        <td><?php echo $row['kode_order']; ?></td>
                        <td><?php echo $row['nama_menu']; ?></td>
                        <td class="text-center">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <span class="btn btn-sm me-md-2 <?php echo ($row['status_pesanan'] == 'disiapkan') ? 'btn-warning' : 'btn-secondary disabled'; ?>">Disiapkan</span>
                                <span class="btn btn-sm <?php echo ($row['status_pesanan'] == 'selesai') ? 'btn-success' : 'btn-secondary disabled'; ?>">Selesai</span>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>                   
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>


<script>
    // inisialisasi waktu terakhir pengecekan
    let clientTimestamp = <?php echo time(); ?>;

    function checkForUpdates() {
        // panggil satu file pengecekan 
        fetch(`/RPL/cek_update.php?timestamp=${clientTimestamp}`)
            .then(response => response.json())
            .then(data => {
                // perbarui timestamp untuk pengecekan berikutnya
                clientTimestamp = Math.floor(Date.now() / 1000);

                // cek notifikasi
                if (data.notifications.length > 0) {
                    let uniqueMeja = new Set();
                    data.notifications.forEach(item => {
                        uniqueMeja.add(item.nomor_meja);
                    });
                    let mejaStr = Array.from(uniqueMeja).join(', ');
                    
                    Swal.fire({
                        title: 'Pesanan Selesai!',
                        text: `Pesanan untuk Meja ${mejaStr} sudah siap diantar.`,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // refresh halaman setelah notifikasi ditutup
                        location.reload();
                    });

                } else if (data.force_refresh) {
                    // jika tidak ada notifikasi, baru cek refresh umum
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // jalankan pengecekan setiap 5 detik
    setInterval(checkForUpdates, 5000);
</script>
