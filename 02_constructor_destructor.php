<?php
// Contoh Constructor dan Destructor dalam PHP

class Produk
{
    public $nama;
    public $harga;

    // Constructor dijalankan otomatis saat object dibuat
    public function __construct($nama, $harga)
    {
        $this->nama = $nama;
        $this->harga = $harga;

        echo "Object produk berhasil dibuat." . PHP_EOL;
    }

    public function tampilkanProduk()
    {
        echo "Nama produk : " . $this->nama . PHP_EOL;
        echo "Harga       : Rp" . number_format($this->harga, 0, ',', '.') . PHP_EOL;
    }

    // Destructor dijalankan saat object dihancurkan
    public function __destruct()
    {
        echo "Object produk " . $this->nama . " selesai digunakan." . PHP_EOL;
    }
}

$produk1 = new Produk("Keyboard", 150000);
$produk1->tampilkanProduk();
