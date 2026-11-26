<?php
require_once "models/ProdukModel.php";

class ProdukController {
    private $model;

    public function __construct($koneksi) {
        $this->model = new ProdukModel($koneksi);
    }

    public function index() {
        $produkList = $this->model->getAllProduk();
        require_once "views/produk/index.php";
    }

    public function create() {
        $error = "";
        require_once "views/produk/create.php";
    }

    public function store() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $kode_produk = trim($_POST["kode_produk"] ?? "");
            $nama_produk = trim($_POST["nama_produk"] ?? "");
            $kategori    = trim($_POST["kategori"] ?? "");
            $harga       = (float) ($_POST["harga"] ?? 0);
            $stok        = (int) ($_POST["stok"] ?? 0);

            if ($kode_produk === "" || $nama_produk === "" || $kategori === "") {
                $error = "Kode produk, nama produk, dan kategori wajib diisi.";
                require_once "views/produk/create.php";
                return;
            }

            $berhasil = $this->model->insertProduk($kode_produk, $nama_produk, $kategori, $harga, $stok);
            if ($berhasil) {
                header("Location: index.php?action=index&status=created");
                exit;
            } else {
                $error = "Gagal menyimpan data produk. Pastikan kode produk tidak duplikat.";
                require_once "views/produk/create.php";
            }
        }
    }

    public function edit() {
        $id = (int) ($_GET["id"] ?? 0);
        $produk = $this->model->getProdukById($id);

        if (!$produk) {
            header("Location: index.php?action=index&status=notfound");
            exit;
        }

        $error = "";
        require_once "views/produk/edit.php";
    }

    public function update() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id          = (int) ($_POST["id"] ?? 0);
            $kode_produk = trim($_POST["kode_produk"] ?? "");
            $nama_produk = trim($_POST["nama_produk"] ?? "");
            $kategori    = trim($_POST["kategori"] ?? "");
            $harga       = (float) ($_POST["harga"] ?? 0);
            $stok        = (int) ($_POST["stok"] ?? 0);

            if ($id <= 0 || $kode_produk === "" || $nama_produk === "" || $kategori === "") {
                $error = "Data tidak valid atau ada field wajib yang kosong.";
                $produk = $this->model->getProdukById($id);
                require_once "views/produk/edit.php";
                return;
            }

            $berhasil = $this->model->updateProduk($id, $kode_produk, $nama_produk, $kategori, $harga, $stok);
            if ($berhasil) {
                header("Location: index.php?action=index&status=updated");
                exit;
            } else {
                $error = "Gagal memperbarui data produk.";
                $produk = $this->model->getProdukById($id);
                require_once "views/produk/edit.php";
            }
        }
    }

    public function delete() {
        $id = (int) ($_GET["id"] ?? 0);
        if ($id > 0) {
            $this->model->deleteProduk($id);
        }
        header("Location: index.php?action=index&status=deleted");
        exit;
    }
}