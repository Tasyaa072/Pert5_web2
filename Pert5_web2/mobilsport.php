<?php 
class MobilSport extends mobil
{
   public $turbo = false;
   function jalankanTurbo()
   {
    $this->turbo = true;
    return "menjalankan turbo!";
   }
}
?>