<?php 
// fungsi merupakan sekumpulan kode yang bisa kita gunakan berulang dengan memanggil nama functionnya saja.
// gunanya supaya:
// - code lebih terstrukur
// - tidak mengulang ulang code yang sama
// - efisiensi penulisan code
// fungsi di php sifatnya camelCase, contoh:

    // function namaFungsi($parameter){
    //     isi function
    // }


    function halo($nama){
        echo "Halo $nama Senang bertemu dengan mu!<br>";
    }

    halo("andri");
    halo("Ujang");
    halo("Tappa");
    halo("Yanto");
    halo("Gugu");

    function penjumlahan($angka1 , $angka2){
        $hasil = $angka1 + $angka2;

        echo $hasil, "<br>";
    }

    penjumlahan(2,3);
    penjumlahan(5,9);
    penjumlahan(21,32)


?>