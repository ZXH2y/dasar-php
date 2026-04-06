<?php 

// array multidimensi adalah array yang didalamnya ada array lagi.

 $mahasiswa = [
    //cara 1 (base practice buat array multidimensi)
    ["nama" => "andri",
    "umur" => 20,
    "hobi" => "kick boxing",
    ],
    ["nama" => "ujang",
    "umur" => 30,
    "hobi" => "mancing",
    ],

    // cara ke 2
    ["fakhri",20,"coding"],
    

 ];

//  cara panggil 1
echo $mahasiswa[0]["nama"];
echo $mahasiswa[1]["umur"];

// cara panggil 2
echo $mahasiswa[2][0];


?>