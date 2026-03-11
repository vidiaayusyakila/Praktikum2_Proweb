<?php
function cetak($arr): void {

    for ($x = 0; $x < count(value:$arr); $x++) {
        echo "Nama: $arr[$x] \n";
    }
}
$nama = array("Andi", "Budi", "Cecep");
cetak(arr: $nama);

//Menghapus elemen menggunakan index
echo "Setelah menghapus elemen pertama menggunakan array_splice \n";
array_splice($nama, 0, 2); //menghapus "Andi"
cetak(arr: $nama);
?>