<?php
// Date Time di PHP digunakan untuk mengambil dan menampilkan informasi tanggal serta waktu sesuai kebutuhan aplikasi, dengan fungsi utama seperti `date()` untuk memformat tampilan waktu (misalnya hari, tanggal, bulan, tahun, jam, menit, detik) dan `date_default_timezone_set()` untuk mengatur zona waktu agar sesuai dengan lokasi seperti `Asia/Makassar`, sehingga waktu yang ditampilkan akurat dan tidak mengikuti default server (biasanya UTC).


date_default_timezone_set('Asia/Makassar');
    
    echo date('Y-m-d H:i:s');
    echo "<br>";
    echo date('D, d/M/Y - H:i:s');

?>