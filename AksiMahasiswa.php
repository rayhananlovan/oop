<?php
    require('Mahasiswa.php');
    $mhs1 = new Mahasiswa();
    $mhs1 -> cetak_Data();
    
    $mhs2 = new Mahasiswa();
    $mhs2 -> isi_Data("V3234071","Ranu Riang Prasetya");
    $mhs2 -> cetak_Data();
    
    $mhs3 = new MahasiswaD3();
    
    $mhs3 -> isi_Data("V3424093", "Islami Al Khadafi", "Karanganyar", 2005);
    $mhs3 -> cetak_Data();