<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Konter CR7</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h3>Selamat Datang, <?= $_SESSION['user'] ?></h3>
    <hr>

    <div class="list-group">
        <a href="index.php?c=produk" class="list-group-item">Produk</a>
        <a href="index.php?c=stok" class="list-group-item">Stok</a>
        <a href="index.php?c=transaksi" class="list-group-item">Transaksi</a>
        <a href="index.php?c=laporan" class="list-group-item">Laporan</a>
        <a href="index.php?c=auth&m=logout" class="list-group-item text-danger">Logout</a>
    </div>
</div>

</body>
</html>
