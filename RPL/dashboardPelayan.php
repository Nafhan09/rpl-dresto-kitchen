<?php
require_once 'koneksi.php';

$query = "SELECT * FROM meja";
$result = mysqli_query($koneksi, $query);
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            Dashboard Ketersediaan Meja
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">No Meja</th>
                            <th scope="col">Kursi</th>
                            <th scope="col" class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // perulangan untuk menampilkan baris data
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <th scope="row"><?php echo $no++; ?></th>
                                <td><?php echo $row['nomor_meja']; ?></td>
                                <td><?php echo $row['kapasitas']; ?></td>
                                <td class="text-center">
                                    <div class="d-grid gap-2 d-md-block">
                                        <?php                                        
                                        if ($row['status'] == 'tersedia') {
                                            // jika meja tersedia
                                            echo '<span class="btn btn-success btn-sm me-2">Tersedia</span>';
                                            echo '<span class="btn btn-danger btn-sm disabled" aria-disabled="true">Tidak Tersedia</span>';
                                        } else {                                            
                                            echo '<span class="btn btn-success btn-sm me-2 disabled" aria-disabled="true">Tersedia</span>';
                                            echo '<span class="btn btn-danger btn-sm">Tidak Tersedia</span>';
                                        }
                                        ?>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>