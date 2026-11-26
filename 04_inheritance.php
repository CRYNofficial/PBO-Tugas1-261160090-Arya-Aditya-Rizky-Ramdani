<?php
// Contoh Inheritance (Pewarisan) dalam PHP

// Class induk
class Kendaraan
{
    protected $merek;

    public function __construct($merek)
    {
        $this->merek = $merek;
    }

    public function infoKendaraan()
    {
        echo "Merek kendaraan: " . $this->merek . PHP_EOL;
    }
}

// Class Mobil mewarisi property dan method dari Kendaraan
class Mobil extends Kendaraan
{
    private $jumlahPintu;

    public function __construct($merek, $jumlahPintu)
    {
        parent::__construct($merek);
        $this->jumlahPintu = $jumlahPintu;
    }

    public function tampilkanInfoMobil()
    {
        $this->infoKendaraan();
        echo "Jumlah pintu   : " . $this->jumlahPintu . PHP_EOL;
    }
}

$mobil1 = new Mobil("Toyota", 4);

echo "=== DATA MOBIL ===" . PHP_EOL;
$mobil1->tampilkanInfoMobil();
