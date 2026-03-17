<?php
include "Mahasiswa.php";
include "MahasiswaTransfer.php";
include "MatKuliah.php";

$matkul_1 = new MataKuliah();
$matkul_2 = new MataKuliah();

$daftar_nilai = [
    "1" => ["sks" => 2, "nilai" => "A"],
    "2" => ["sks" => 4, "nilai" => "A"],
    "3" => ["sks" => 3, "nilai" => "B"],
];

$mahasiswa_1 = new MahasiswaTransfer($daftar_nilai);

$matkul_1->setData("A11.15323", "Pemrograman Berbasis Objek");
$matkul_2->setData("A11.15322", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.2024.15762", "Aditya Wisnu Pradana", [$matkul_1, $matkul_2], "2006-07-03");

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";