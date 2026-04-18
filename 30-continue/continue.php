<?php
    
    $warna = ['merah','biru','kuning','hitam','hijau','merah','biru','biru','kuning','hijau','merah','biru','hitam','biru','kuning'];

    // continue digunakan untu melewati atau nge-skip suatu kondisi bila terpenuhi
    foreach($warna as $key => $value) {
        
        // kalau ketemu warnah hitam, bakal di loncatin/ di skip
        if($value == 'hijau') {
            continue;
        }

        echo "Warna pada elemen array ke-$key adalah $value <br>";
    }

?>