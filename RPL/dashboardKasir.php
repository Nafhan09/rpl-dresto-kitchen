<!-- Database -->
<?php include "DBkasir1.php"; ?>
<!-- end Database -->

<div class="col-lg-9 mt-2">
    <!-- pendapatan bulan ini -->
    <div class="card">
        <div class="card-header">
            Pendapatan
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-3">
                    <div class="card card-dashboard">
                        <div class="card-body">
                            <h5 class="card-title">Pendapatan Bulan Ini</h5>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-cash fs-1 me-3"></i>
                                <span class="fs-2"><?php echo number_format($pendapatan_bulan_ini, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-3">
                    <div class="card card-dashboard">
                        <div class="card-body">
                            <h5 class="card-title">Transaksi Bulan Ini</h5>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-coin fs-1 me-3"></i>
                                <span class="fs-2"><?php echo $transaksi_bulan_ini; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end -->

    <!-- histori transaksi -->
    <div class="card mt-3">
        <div class="card-header">
            Transaksi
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
                            <th scope="col">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($result_history) > 0) {
                            while ($row = mysqli_fetch_assoc($result_history)) { ?>
                                <tr>
                                    <th scope="row"><?php echo $no++; ?></th>
                                    <td><?php echo $row['nomor_meja']; ?></td>
                                    <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal_bayar'])); ?></td>
                                    <td><?php echo $row['kode_order']; ?></td>
                                    <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada riwayat transaksi untuk bulan ini.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- end -->
</div>