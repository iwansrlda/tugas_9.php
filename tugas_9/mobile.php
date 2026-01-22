<?php
class Mobil {
    public $merk;

    public function infoMobil() {
        echo "Merk Mobil: " . $this->merk . "<br>";
    }
}

// Objek pertama
$mobil1 = new Mobil();
$mobil1->merk = "Toyota";

// Objek kedua
$mobil2 = new Mobil();
$mobil2->merk = "Honda";

// Menampilkan info
$mobil1->infoMobil();
$mobil2->infoMobil();
?>
