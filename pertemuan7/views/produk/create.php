<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Penjualan MVC</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; }
        input, select { width: 320px; padding: 7px; }
        button { padding: 8px 14px; background: #198754; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        a { margin-left: 10px; }
        .error { color: #b02a37; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h2>Tambah Produk</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="index.php?action=store" method="POST">
        <div class="form-group">
            <label for="kode_produk">Kode Produk</label>
            <input type="text" id="kode_produk" name="kode_produk" required placeholder="Contoh: PRD-003">
        </div>

        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" required placeholder="Contoh: Matcha Latte">
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" step="100" required value="0">
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" required value="0">
        </div>

        <button type="submit">Simpan Produk</button>
        <a href="index.php?action=index">Kembali</a>
    </form>
</body>
</html>