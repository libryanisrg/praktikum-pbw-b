<?php
class ProdukModel {
    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function getAllProduk() {
        $sql = "SELECT * FROM produk ORDER BY id DESC";
        $result = mysqli_query($this->koneksi, $sql);
        $data = [];

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getProdukById($id) {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM produk WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function insertProduk($kode_produk, $nama_produk, $kategori, $harga, $stok) {
        $stmt = mysqli_prepare(
            $this->koneksi,
            "INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sssdi", $kode_produk, $nama_produk, $kategori, $harga, $stok);
        return mysqli_stmt_execute($stmt);
    }

    public function updateProduk($id, $kode_produk, $nama_produk, $kategori, $harga, $stok) {
        $stmt = mysqli_prepare(
            $this->koneksi,
            "UPDATE produk SET kode_produk = ?, nama_produk = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "sssiii", $kode_produk, $nama_produk, $kategori, $harga, $stok, $id);
        return mysqli_stmt_execute($stmt);
    }

    public function deleteProduk($id) {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM produk WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }
}