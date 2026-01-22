<?php
class Mahasiswa {
    public $nama;

    public function tampilkanNama() {
        echo "Nama Mahasiswa: " . $this->nama;
    }
}

// Membuat objek
$mhs = new Mahasiswa();
$mhs->nama = "Riswan Iwan";

// Menampilkan nama
$mhs->tampilkanNama();
?>
