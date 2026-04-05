<?php 

    $nama = "Andri"; // string

    // Manipulasi String
    $text = "Belajar php di kelasfullstack";
    echo strlen($text); // strlen() menghitung jumlah karakter string
    echo "<br>";
    echo strtoupper($text); // strtoupper() mengubah string menjadi huruf besar semua
    echo "<br>";
    echo strtolower($text); // strtolower() mengubah string menjadi huruf kecil semua
    echo "<br>";
    echo ucfirst($text); // ucfirst() mengubah huruf pertama menjadi huruf besar
    echo "<br>";
    echo ucwords($text);  // ucwords() mengubah huruf pertama setiap kata menjadi huruf besar
    echo "<br>";
    echo strrev($text); // strrev() membalikkan string
    echo "<br>";
    echo str_replace("kelasfullstack", "kelas Andri", $text); // str_replace() mengganti kata tertentu dengan kata lain
    echo "<br>";
    echo str_repeat($text, 5); // str_repeat() mengulang string sebanyak n(5) kali
    

?>