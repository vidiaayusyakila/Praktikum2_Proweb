<?php

$desimal = $_GET['angka'] ?? 0;

$hexa = "";

if($desimal == 0){
    $hexa = "0";
}else{

    while($desimal > 0){
        $sisa = $desimal % 16;

        if($sisa < 10){
            $hexa = $sisa . $hexa;
        }else{
            if($sisa == 10) $hexa = "A".$hexa;
            else if($sisa == 11) $hexa = "B".$hexa;
            else if($sisa == 12) $hexa = "C".$hexa;
            else if($sisa == 13) $hexa = "D".$hexa;
            else if($sisa == 14) $hexa = "E".$hexa;
            else if($sisa == 15) $hexa = "F".$hexa;
        }

        $desimal = floor($desimal / 16);
    }
}

echo "Hasil Hexadecimal: ".$hexa;

?>