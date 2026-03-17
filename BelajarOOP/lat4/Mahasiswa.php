<?php
class Mahasiswa{
        private $nim, $nama, $matkul, $tgl_lahir;
        protected $status;
        private  $umur;
        public function __construct(){
            $this->status = "Aktif";
        }

        public function setData($nim, $nama, $matkul, $tgl_lahir){
            $this->nama = $nama;
            $this->nim = $nim;
            $this->matkul = $matkul;
            $this->tgl_lahir = $tgl_lahir;
            $this->setUmur();
        }

        public function setUmur(){
            $this->umur = date ("Y") - substr($this->tgl_lahir, 0, 4);
        }

        public function getData(){
            return[
                "NIM : "=>$this->nama,
                "Nama : "=>$this->nim,
                "Matkul : "=>$this->matkul,
                "Tanggal Lahir : "=>$this->tgl_lahir,
                "Umur : "=>$this->umur,
                "Status : "=>$this->status
            ];
        }
    }
?>