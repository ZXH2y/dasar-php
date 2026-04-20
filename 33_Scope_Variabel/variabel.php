<?php 

    // Global = Variabel yang dibuat diluar fungsi, yang hanya bisa dipakai diluar fungsi
    // Lokal = variabel yang dibuat didalam fungsi, hanya bisa dipakai dialam fungsi itu saja

     $nama = "Andri";      // <= nah ini yang disebut variabel global

    // function halo(){
    //     $nama = "Badutt";                  // <=  ini variabel lokal
    //     echo "Woy ajg $nama";
    // }


    // cara menggunakan variabel global di dalam function:
    function haloKamu() {
        global $nama; //ambil variabel global
        echo "Halo $nama, apa kabarmu hari ini?";
    }

    haloKamu();
    // halo();

?>