<?php
function cetak($arr): void {
    
for ($x = 0; $x < count(value: $arr); $x++) {
        echo "Nama: $arr[$x] \n";
    }
}
    
$nama = array("Andi", "Budi", "Caca");
cetak(arr: $nama);
//Cara mengupdate dengan index
echo "Setelah diupdate: \n";
$nama[2] = "Zaim";
cetak(arr: $nama);
?>