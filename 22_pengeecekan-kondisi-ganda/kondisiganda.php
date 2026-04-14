<?php

    // kita akan belajar pengecekan kondisi ganda menggunakan logika DAN dengan OR
    // logika && (AND) , kedua kondisi harus true
    // logika || (OR), cukup salah satu yang true maka otuput akan true. 


    // contoh AND (&&)

    // $ukuran = "XL";
    // $warna = "merah";
    // $harga = 70000;


    // if($ukuran == "XL" && $warna == "merah"){
    //     $biaya_tambahan = 5000;
    //     $total_biaya = $harga + $biaya_tambahan;

    //     echo "Biaya yang di kenakan adalah : ", $total_biaya;
    // }else{
    //     echo "Biaya yang dikenanakan adalah : ", $harga;
    // }


    // contoh OR ( || )

    $tujuan = "Surabaya";
    $harga = 300000;
    $diskon = 150000;

    if ($tujuan == "Jakarta" || $tujuan == "Malang") {
        $harga = $harga - $diskon;
    }

    echo "Harga tiket adalah " , $harga;

?>