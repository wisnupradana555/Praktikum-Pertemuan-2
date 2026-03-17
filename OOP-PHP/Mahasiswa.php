<?php
class Mahasiswa{
    private $nim, $nama, $prodi, $fakultas;

    function setData($nim, $nama, $prodi){
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
    }
    function getData(){
        return[
            'nim' => $this->nim,
            'nama' => $this->nama,
            'prodi' => $this->prodi,
        ];
    }
    function printData(){
        echo "NIM : " . $this->nim . "<br>";
        echo "Nama : " . $this->nama . "<br>";
        echo "Prodi : " . $this->prodi . "<br>";
    }
}