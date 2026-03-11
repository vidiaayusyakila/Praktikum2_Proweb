<?php
// 1. input uang modal Pak Dengklek
$modal = isset($_GET['n']) ? $_GET['n'] : 0;

if ($modal < 2) {
    echo "Masukkan nilai N melalui URL,";
    exit;
}

function cek_bilangan_prima($angka) {
    if ($angka < 2) return false;
    for ($i = 2; $i <= sqrt($angka); $i++) {
        if ($angka % $i == 0) return false;
    }
    return true;
}

function hitung_cara_bungkus($total_telur) {
    $jumlah_cara = 0;
    for ($i = 1; $i <= sqrt($total_telur); $i++) {
        if ($total_telur % $i == 0) {
            if ($i * $i == $total_telur) {
                $jumlah_cara += 1;
            } else {
                $jumlah_cara += 2;
            }
        }
    }
    return $jumlah_cara;
}

$tipe_telur_terbaik = 0;
$rekor_kemasan_terbanyak = 0;

// 4. Mencari tipe telur p
for ($p = 2; $p <= $modal; $p++) {
    if ($modal % $p == 0) { 
        if (cek_bilangan_prima($p)) { 
            
            $isi_telur = $modal * $p;
            $hasil_hitung = hitung_cara_bungkus($isi_telur);
            
            // bandingan hail saat ini lebih banyak dari rekor sebelumnya
            if ($hasil_hitung > $rekor_kemasan_terbanyak) {
                $rekor_kemasan_terbanyak = $hasil_hitung;
                $tipe_telur_terbaik = $p;
            }
        }
    }
}
echo $tipe_telur_terbaik;
?>