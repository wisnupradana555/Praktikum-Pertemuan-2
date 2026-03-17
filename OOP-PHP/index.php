<?php
include "Mahasiswa.php";
echo "Data Mahasiswa<br>";
$MahasiswaIT = new Mahasiswa();
$MahasiswaIT-> setData('A11.2024.15762', 'Aditya Wisnu Pradana', 'Fakultas Ilmu Komputer');
print_r($MahasiswaIT->printData());
