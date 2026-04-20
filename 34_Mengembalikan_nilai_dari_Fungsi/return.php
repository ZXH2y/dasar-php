<?php 
// cara mengembalikan nilai dari sebuah fungsi adalah menggunakan return, ini terjadi apabila di dalam fungsi tersebut terdapat sebuah proses atau operasi, misalnya operasi perkalian, penjumlahan, pengurangan, pembagian dna lain sebagainya

// contoh:

$alas = 10;
$tinggi = 5;

function luasSegitiga($alas, $tinggi){
    $luas = $alas * $tinggi / 2;
    return $luas;
}

echo "Luas segitaiga adalah:  " . luasSegitiga($alas, $tinggi);





?>