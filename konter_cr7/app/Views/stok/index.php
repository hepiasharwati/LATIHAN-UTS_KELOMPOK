<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3>Manajemen Stok</h3>
<a href="index.php?c=stok&m=create" class="btn btn-primary mb-3">Tambah Stok Baru</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td>
            <a href="index.php?c=stok&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="index.php?c=stok&m=delete&id=<?= $row['id'] ?>" 
               onclick="return confirm('Hapus stok?')"
               class="btn btn-danger btn-sm">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="index.php?c=dashboard" class="btn btn-secondary">Kembali</a>

</body>
</html>
