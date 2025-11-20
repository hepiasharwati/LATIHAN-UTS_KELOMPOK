<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h4>Tambah Transaksi</h4>
            <a href="index.php?c=transaksi" class="btn btn-light btn-sm">Kembali</a>
        </div>
        <div class="card-body">

            <form action="index.php?c=transaksi&m=store" method="POST">

                <div class="mb-3">
                    <label for="id_produk" class="form-label">Produk</label>
                    <select name="id_produk" id="id_produk" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php while ($p = $produk->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?> (Rp <?= number_format($p['harga']) ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="qty" class="form-label">Qty</label>
                    <input type="number" name="qty" id="qty" class="form-control" min="1" value="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <div class="badge bg-warning text-dark p-2" id="harga">0</div>
                    <input type="hidden" name="harga" id="harga_input">
                </div>

                <div class="mb-3">
                    <label class="form-label">Total</label>
                    <div class="badge bg-success text-white p-2" id="total">0</div>
                    <input type="hidden" name="total" id="total_input">
                </div>

                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
            </form>

        </div>
    </div>

</div>

<script>
// otomatis isi harga & total saat pilih produk
const produkSelect = document.getElementById('id_produk');
const hargaBadge = document.getElementById('harga');
const totalBadge = document.getElementById('total');
const hargaInput = document.getElementById('harga_input');
const totalInput = document.getElementById('total_input');
const qtyInput = document.getElementById('qty');

// array harga produk
const produkHarga = {
    <?php
    $produk->data_seek(0); // reset pointer
    while ($p = $produk->fetch_assoc()) {
        echo "'{$p['id']}': {$p['harga']},";
    }
    ?>
};

function updateHarga() {
    const id = produkSelect.value;
    const harga = produkHarga[id] || 0;
    hargaBadge.textContent = "Rp " + harga.toLocaleString();
    hargaInput.value = harga;
    updateTotal();
}

function updateTotal() {
    const qty = parseInt(qtyInput.value) || 0;
    const harga = parseInt(hargaInput.value) || 0;
    const total = qty * harga;
    totalBadge.textContent = "Rp " + total.toLocaleString();
    totalInput.value = total;
}

produkSelect.addEventListener('change', updateHarga);
qtyInput.addEventListener('input', updateTotal);
</script>

</body>
</html>
