<?php
// integer dan float adalah tipe data untuk menyimpan angka
// integer itu bilangan bulat, sedangkan float itu bilangan desimal(yang memiliki koma) atau bilangan presisi tinggi


 $umur = 25; //integer
 $tinggi = 1.75; //float
 $angka_string = "50";

echo "Umur: " . $umur . "<br>";
echo "Tinggi: " . $tinggi;
echo "<br>";
// penjumlahan lintas tipe data, di bahasa pemrograman lain belum tentu bisa.
echo $umur + $tinggi;
echo "<br>";
echo $umur + $tinggi + $angka_string;

?>