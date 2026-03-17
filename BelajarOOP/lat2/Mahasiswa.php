<?php
class Mahasiswa{
        private $nim, $matkul;
        public  $nama;
        public function setData($nim, $nama, $matkul){
            $this->nama = $nama;
            $this->nim = $nim;
            $this->matkul = $matkul;
        }
        public function getData(){
            return[
                $this->nama,
                $this->nim,
                $this->matkul,
            ];
        }
    }
?>