<?php 
//  foreach merupakan perulangan khusus untuk mengeluarkan data data yang ada di dalam array.

    $kumpulanwarna = ['merah','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning'];

    // foreach untuk mengeluarkan semua data di dalam array:
    foreach($kumpulanwarna as $warna){
        echo "warna saat ini adalah $warna</br>";
    }

    // foreach untuk mengeluarkan data di dalam array berdasarkan index:
    foreach($kumpulanwarna as $key => $value){
        echo "Warna saat ini pada index ke-$key adalah $value</br>";
    }
    
    // foreach untuk mencari elemen tertentu di dalama array 

  $jumlah_merah = 0;
    
    foreach($kumpulanwarna as $warna) {
        if($warna == 'merah') {
            $jumlah_merah++;
        }
        echo "Warna saat ini adalah $warna <br>";
    }

    echo "Jumlah warna merah adalah $jumlah_merah";

?>