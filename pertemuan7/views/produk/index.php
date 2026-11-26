<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk - Penjualan MVC</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { display: inline-block; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-add { background: #198754; color: #fff; }
        .btn-edit { background: #0d6efd; color: #fff; }
        .btn-del { background: #dc3545; color: #fff; }
        .alert { padding: 10px; background: #e7f5ff; border-left: 4px solid #0d6efd; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h2>Data Produk (Penjualan MVC)</h2>

    <?php if (isset($_GET["status"])): ?>
        <div class="alert">
            <?php
            $status = $_GET["status"];
            if ($status === "created") echo "Data produk berhasil ditambahkan.";
            elseif ($status === "updated") echo "Data produk berhasil diperbarui.";
            elseif ($status === "deleted") echo "Data produk berhasil dihapus.";
            elseif ($status === "notfound") echo "Data produk tidak ditemukan.";
            ?>
        </div>
    <?php endif; ?>

    <a href="index.php?action=create" class="btn btn-add">+ Tambah Produk</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($produkList)): ?>
                <?php $no = 1; foreach ($produkList as $item): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($item["kode_produk"]); ?></td>
                        <td><?= htmlspecialchars($item["nama_produk"]); ?></td>
                        <td><?= htmlspecialchars($item["kategori"]); ?></td>
                        <td>Rp <?= number_format((float)$item["harga"], 0, ",", "."); ?></td>
                        <td><?= (int)$item["stok"]; ?></td>
                        <td>
                            <a href="index.php?action=edit&id=<?= (int)$item["id"]; ?>" class="btn btn-edit">Edit</a>
                            <a href="index.php?action=delete&id=<?= (int)$item["id"]; ?>" class="btn btn-del" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data produk.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>