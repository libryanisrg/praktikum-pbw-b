<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Penjualan MVC</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; }
        input, select { width: 320px; padding: 7px; }
        button { padding: 8px 14px; background: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        a { margin-left: 10px; }
        .error { color: #b02a37; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h2>Edit Produk</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="index.php?action=update" method="POST">
        <input type="hidden" name="id" value="<?= (int)$produk["id"]; ?>">

        <div class="form-group">
            <label for="kode_produk">Kode Produk</label>
            <input type="text" id="kode_produk" name="kode_produk" required value="<?= htmlspecialchars($produk["kode_produk"]); ?>">
        </div>

        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" required value="<?= htmlspecialchars($produk["nama_produk"]); ?>">
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <?php $kat = $produk["kategori"]; ?>
                <option value="Makanan" <?= $kat === "Makanan" ? "selected" : ""; ?>>Makanan</option>
                <option value="Minuman" <?= $kat === "Minuman" ? "selected" : ""; ?>>Minuman</option>
                <option value="Elektronik" <?= $kat === "Elektronik" ? "selected" : ""; ?>>Elektronik</option>
                <option value="Lainnya" <?= $kat === "Lainnya" ? "selected" : ""; ?>>Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" step="100" required value="<?= (float)$produk["harga"]; ?>">
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" required value="<?= (int)$produk["stok"]; ?>">
        </div>

        <button type="submit">Update Produk</button>
        <a href="index.php?action=index">Kembali</a>
    </form>
</body>
</html>