<!--Database  -->
<?php include "DBkoki.php"; ?>
<!-- end Database -->

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            Halaman Pesanan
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
                            <form action="/RPL/proses_koki.php" method="POST" class="d-inline">
                                <input type="hidden" name="id_detail" value="<?php echo $row['id_detail']; ?>">
                                <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" name="action" value="terima" class="btn btn-warning btn-sm me-md-2" <?php echo ($row['status_pesanan'] != 'diterima') ? 'disabled' : ''; ?>>Disiapkan</button>
                                    <button type="submit" name="action" value="siapkan" class="btn btn-success btn-sm" <?php echo ($row['status_pesanan'] != 'disiapkan') ? 'disabled' : ''; ?>>Selesai</button>                                                                                
                                </div>
                            </form>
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
    // fungsi ini akan berjalan setiap 5 detik
    setInterval(function() {
        // panggil file pemeriksa
        fetch('/RPL/cek_update1.php')
            .then(response => response.json())
            .then(data => {
                // jika server ada update, refresh halaman
                if (data.update) {
                    location.reload();
                }
            })
            .catch(error => console.error('Error checking for updates:', error));
    }, 5000); // 5000 milidetik = 5 detik
</script>