<?php 

// break digunakan untuk menghentikan program apabila suatu perulangan atau proses apabila dirasa sudah selesai.


// contoh kita mau cari warna hitam didalam banyaknya array
  $kumpulanwarna = ['merah','biru','kuning','hitam','hijau','merah','biru','biru','kuning','hijau','merah','biru','biru','kuning'];


  foreach($kumpulanwarna as $key => $warna){
    echo "Warna pada elemen array ke-$key adalah $warna <br>";
    // stop kalau udah  ketemu
    if($warna == 'hitam'){
        echo "Warnah hitam udah ketemu, ada di index ke $key <br>";
        break;
    }
  }



?>