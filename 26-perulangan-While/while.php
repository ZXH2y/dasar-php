<?php
    // while digunakan untuk mekukan perulangan, bdedanya while cuma punya 1 kondisi.
    // while(kondisi){

    // }


    // $i = 1;

    // while($i <= 20){
    //     echo "nomor antrian ke-$i</br>";
    //     $i++;
    // }


     $warna = ['merah','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru'];


     $jumlah = 0;
     $i = 0;
     do{
        if($warna[$i] == 'merah'){
            $jumlah++;
        }
         $i++;
     }while($i < count($warna));
       
        
        echo "Jumlah Warnah merah adalah $jumlah";
     

?>