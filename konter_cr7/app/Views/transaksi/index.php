<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Transaksi Penjualan 
            <span class="badge bg-primary"><?= $data ? $data->num_rows : 0 ?></span>
        </h3>
        <a href="index.php?c=transaksi&m=create" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Transaksi
        </a>
    </div>

    <!-- Card Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($data && $data->num_rows > 0): ?>
                            <?php while ($row = $data->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= $row['qty'] ?></span></td>
                                    <td><span class="badge bg-warning text-dark">Rp <?= number_format($row['total']) ?></span></td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <a href="index.php?c=transaksi&m=edit&id=<?= $row['id'] ?>" 
                                           class="btn btn-warning btn-sm mb-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <button class="btn btn-danger btn-sm mb-1" 
                                                data-bs-toggle="modal" data-bs-target="#hapusModal<?= $row['id'] ?>">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>

                                        <!-- Modal konfirmasi hapus -->
                                        <div class="modal fade" id="hapusModal<?= $row['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menghapus transaksi 
                                                        <strong>ID <?= $row['id'] ?></strong>?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="index.php?c=transaksi&m=delete&id=<?= $row['id'] ?>" 
                                                           class="btn btn-danger">Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Modal -->
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center p-3">Belum ada transaksi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <a href="index.php?c=dashboard" class="btn btn-secondary mt-3">Kembali</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
