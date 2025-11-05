<?php 
require_once "Product.php";
//BUAT OBJEK
$produk = new product("aple",20000);
echo $produk->getNama();
echo "<br>";
echo $produk->getHarga();
?>