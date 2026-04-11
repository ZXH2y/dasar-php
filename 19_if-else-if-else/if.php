<?php 
/**
 * Demonstrasi penggunaan struktur kontrol if-else if-else
 * 
 * File ini menunjukkan cara menggunakan kondisional bersarang (if-else if-else)
 * untuk membuat logika pengambilan keputusan yang lebih kompleks dengan
 * multiple conditions (beberapa kondisi).
 * 
 * Struktur if-else if-else memungkinkan program untuk:
 * - Mengecek kondisi pertama dengan 'if'
 * - Mengecek kondisi alternatif dengan 'else if' (bisa lebih dari satu)
 * - Menjalankan kode default dengan 'else' jika semua kondisi tidak terpenuhi
 * 
 * @category Tutorial PHP Dasar
 * @package  Kontrol Alur Program
 * @author   
 * @version  1.0
 */
// logika else if (kecuali jika)

    $nilai = 50;

    if($nilai >= 90)
    {
        echo "Nilai Kamu A";
    }
    else if($nilai >= 80 && $nilai <= 89) {
        echo "Nilai Kamu B";
    }
    else if($nilai >= 70 && $nilai <= 79){
        echo "Nilai kamu C";
    }else{
        echo "Nilai tidak valid";
    }
?>  