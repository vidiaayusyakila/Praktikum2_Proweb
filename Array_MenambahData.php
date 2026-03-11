<?php

function cetak($arr): void {

    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x] \n";
    }
}
$nama = array("Andi", "Budi", "Cecep");
cetak(arr: $nama);
//Cara menambah data dengan index
echo "Setelah diadd satu buah nilai: \n";
$nama[] = "Zaim";
cetak(arr: $nama);
//Cara menambah data dengan index tertentu
echo "Setelah diadd dengan index tertentu: \n";
array_push($nama, "Mega", "Caca");
cetak($nama);
?>