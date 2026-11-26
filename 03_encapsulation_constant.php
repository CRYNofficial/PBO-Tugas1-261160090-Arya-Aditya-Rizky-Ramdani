<?php
// Contoh Encapsulation dan Constant dalam PHP

class RekeningBank
{
    // Property private tidak dapat diakses langsung dari luar class
    private $pemilik;
    private $saldo;

    // Constant memiliki nilai tetap
    public const NAMA_BANK = "Bank Informatika";

    public function __construct($pemilik, $saldoAwal)
    {
        $this->pemilik = $pemilik;
        $this->saldo = $saldoAwal;
    }

    // Getter untuk membaca data private
    public function getPemilik()
    {
        return $this->pemilik;
    }

    public function getSaldo()
    {
        return $this->saldo;
    }

    // Method untuk mengubah saldo dengan aturan tertentu
    public function setor($jumlah)
    {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            echo "Setoran berhasil." . PHP_EOL;
        } else {
            echo "Jumlah setoran harus lebih dari 0." . PHP_EOL;
        }
    }
}

$rekening = new RekeningBank("Arya Aditya Rizky Ramdani", 500000);

echo "=== INFORMASI REKENING ===" . PHP_EOL;
echo "Bank   : " . RekeningBank::NAMA_BANK . PHP_EOL;
echo "Pemilik: " . $rekening->getPemilik() . PHP_EOL;
echo "Saldo  : Rp" . number_format($rekening->getSaldo(), 0, ',', '.') . PHP_EOL;

$rekening->setor(100000);

echo "Saldo setelah setor: Rp" .
    number_format($rekening->getSaldo(), 0, ',', '.') . PHP_EOL;
