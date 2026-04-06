<?php 

    $buah = ["Apel","Jeruk","Semangka", "Tomat"];
    $sayur = ["Timun","Wortel","Kol", "Tomat"];


    


    // function untuk manipulasi array:

    // array_pop($buah); //menghapus elemen terakhir dari array
    // array_push($buah, "Mangga"); //menambahkan elemen baru ke dalam array
    // echo count($buah); //menghitung jumlah elemen dalam array
    // echo implode("- ", $buah); // menampilkan semua isi array dengan pemisah
    // echo array_search("Semangka", $buah); //mencari posisi(index) elemen dalam array


    // function untuk mengabungkan array:
    $tanaman = array_merge($buah, $sayur); //menggabungkan dua array
    // echo implode(", ", $tanaman);


    // function menghapus data yang duplikat dalam array:
    $tanaman2 = array_unique($tanaman);
    // echo implode(", ", $tanaman2);

    // function untuk mengeluarkan data yang berbedan antara dua array:
    $tanaman3 = array_diff($buah, $sayur); 
    // echo implode(", ", $tanaman3);

    // function untuk mengeluarkan data yang sama antara dua array:
    $tanaman4 = array_intersect($buah, $sayur);
    echo implode(", ", $tanaman4);
?>