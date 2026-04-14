<?php 


// bermain dengan array menggunakan for, contoh kita pengen tahu berapa jumlah warna biru dalam array tanpa harus hitung dengan if secara manual.
 $warna = ['merah','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning','hijau','merah','biru'];


 $jumlah = 0;
 $warna_lain = 0;

 for($i = 0; $i < count($warna); $i++){
    if($warna[$i] == 'merah'){
        $jumlah++;
    }else{
        $warna_lain++;

    }
 }
 echo "total elemen adalah: ",count($warna);
 echo"Jumlah warna biru adalah $jumlah";
echo "jumlah warna lain adalah : $warna_lain";

?>