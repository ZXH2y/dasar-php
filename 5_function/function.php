<?php
//  function itu adalah sebuah blok kode yang dapat digunakan berulang kali dengan memanggil nama function tersebut. Function dapat memiliki parameter dan juga dapat mengembalikan nilai.

    function penjumlahan($a, $b) {
        return $a + $b;
    }

    $hasil = penjumlahan(5, 10);
    echo $hasil; // Output: 15

    echo "<br>";
    function pengurangan($a, $b){
        echo $a - $b;
    }
    pengurangan(9, 5); // Output: 4

    function spasi(){
        echo "<br><br><br>";
    }

    function nama($name){
        echo "Nama saya adalah " . $name;
    }

    spasi();
    $hasil3 = penjumlahan(7, 8);
    echo $hasil3;
    spasi();
    nama("andri");

    ?>
