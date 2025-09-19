<?php
    class Mahasiswa {
        public $nim;
        public $nama;
        public $kota;
        public $tahun;

        
        function __contruct(){
            $this->nim = "V32";
            $this->nama = "Ranu Riang Prasetya";
            $this->kota = "Solo";
            $this->tahun = 0;
        }

        function isi_Data($nim, $nama, $kota="Solo", $tahun="2006"){
            $this->nim = $nim;
            $this->nama = $nama;
            $this->kota = $kota;
            $this->tahun = $tahun;
        }

        function cetak_Data(){
            echo "<hr>";
            echo "NIM Mahasiswa :".$this->nim."</br>";
            echo "Nama Mahasiswa :".$this->nama."</br>";
            echo "Kota Mahasiswa :".$this->kota."</br>";
            echo "Tahun Mahasiswa :".$this->tahun."</br>";
            echo "Tahun Mahasiswa :".$this->hitung_Umur()."</br>";
        }

        function hitung_Umur()
        {
            $hasil = 2025-$this->tahun;
            return $hasil;
        }
    }

    class MahasiswaD3 extends Mahasiswa {
        var $judulTA;

        function __contruct(){
            parent :: __contruct();
            $this->judulTA = "belum ada judul";
        }

        function beri_Judul_TA($judul){
            $this->judulTA = $judul;
        }

        function cetak_Data(){
            parent :: cetak_Data();
            echo "judul TA Mahasiswa :".$this->judulTA."</br>";
        }
    }
?>