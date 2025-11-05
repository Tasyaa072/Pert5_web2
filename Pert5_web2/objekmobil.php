<?php 
require_once "mobil.php";
require_once "mobilsport.php";

// Objek mobil
$brio = new mobil("Brio", "Honda", 2020);
echo $brio->infoMobil();

// Objek mobil sport
$lambo = new mobilsport("Lamborghini", "Lamborghini", 2022);
echo $lambo->infoMobil();
echo $lambo->jalankanTurbo();


//    $mobilSatu = new mobil("Brio","Honda",2020);
  
//    // MENAMPILKAN DATA MOBIL
//     echo "Nama : $mobilSatu->nama <br>";
//     echo "Merk : $mobilSatu->merk <br>";
//     // echo "Tahun : $mobilSatu->tahun <br>";
   
//     echo "<br>";
     
//    $mobilDua = new mobil("Kijang","Toyota",1990);
//    // MENAMPILKAN DATA MOBIL
//     echo "Nama : $mobilDua->nama <br>";
//     echo "Merk : $mobilDua->merk <br>";
//     echo "Warna : $mobilDua->warna <br>";
//     echo "Tahun : $mobilDua->tahun <br>";
    
     
//     $mobilSatu->tambahKecepatan();
//   // var_dump($mobilSatu);
//   // var_dump($mobilDua);

?>