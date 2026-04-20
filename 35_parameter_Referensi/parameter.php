<?php
/**
 * Parameter referensi di PHP ditandai dengan simbol & di depan nama variabel.
 * 
 * 
 * gunanya, supaya nilai dari variabel lokal yanga ada di function tidak ter timpah
 */


function Halo(&$nama, &$alamat){
    $nama = "Alice";
    $alamat = "liba";
}

$nama = "Ica";
$alamat ="Pare";

// kalau kita ga pake &, dia akan nampilin Ica dan pare, alias nilai variabel $nama dan $alamat di dalam function halo, ke timpah sama nilai variabel $nama dan $alamat di luar function, nahh untuk mengindari hal seperti ini, maka di dalam parameter function kita tambahkan & sebelum nama variabel seperti contoh di atas
Halo($nama, $alamat);

echo $nama, $alamat;



?>