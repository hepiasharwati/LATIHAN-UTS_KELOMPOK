<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    <h3>Data Produk</h3>
    <a href="index.php?c=produk&m=create" class="btn btn-primary mb-3">+ Tambah Produk</a>
    <a href="index.php?c=dashboard" class="btn btn-secondary mb-3">Kembali</a>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['harga'] ?></td>
                <td>
                    <a href="index.php?c=produk&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a onclick="return confirm('Hapus produk ini?')" href="index.php?c=produk&m=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Del</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
