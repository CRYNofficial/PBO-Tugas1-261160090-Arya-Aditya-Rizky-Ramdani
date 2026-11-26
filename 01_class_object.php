<?php
// Contoh Class dan Object dalam PHP

class Mahasiswa
{
    public $nama;
    public $nim;
    public $jurusan;

    public function tampilkanData()
    {
        echo "Nama    : " . $this->nama . PHP_EOL;
        echo "NIM     : " . $this->nim . PHP_EOL;
        echo "Jurusan : " . $this->jurusan . PHP_EOL;
    }
}

// Membuat object dari class Mahasiswa
$mahasiswa1 = new Mahasiswa();
$mahasiswa1->nama = "Arya Aditya Rizky Ramdani";
$mahasiswa1->nim = "261160090";
$mahasiswa1->jurusan = "Teknik Informatika";

echo "=== DATA MAHASISWA ===" . PHP_EOL;
$mahasiswa1->tampilkanData();
