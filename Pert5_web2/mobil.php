<?php 
class mobil 
{
    var string $nama;
    var ?string $merk = null;
    var int $tahun;

    // Konstruktor
    public function __construct(string $nama, ?string $merk, int $tahun)
    {
        $this->nama = $nama;
        $this->merk = $merk;
        $this->tahun = $tahun;
    }
    
    // Fungsi info mobil
    public function infoMobil()
    {
        return "Nama Mobil : $this->nama <br>" 
             . "Merk : $this->merk <br>" 
             . "Tahun : $this->tahun <br>";
    }

    // Fungsi tambahan
    public function tambahKecepatan() 
    {
        echo "Kecepatan bertambah";
    }
}
?>
