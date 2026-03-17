<?php
include "Mahasiswa.php";
include "MatKuliah.php";

$mahasiswa_1 = new Mahasiswa();
$matkul_1 = new MataKuliah();
$matkul_2 = new MataKuliah();

$matkul_1->setData("A11.15323", "Pemrograman Berbasis Objek");
$matkul_2->setData("A11.15322", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.2024.15762", "Aditya Wisnu Pradana", [$matkul_1, $matkul_2], "2006-07-03");

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";