<?php

// perulangan For menggunakan PHP.


// daripada lu ngulang code yang sama kayak gini:
echo("hari ke 1 <br>");
echo("hari ke 2 <br>");
echo("hari ke 3 <br>");
echo("hari ke 4 <br>");
echo("hari ke 5 <br>");
echo("hari ke 6 <br>");
echo("hari ke 7 <br>");
echo("hari ke 8 <br>");
echo("hari ke 9 <br>");
echo("hari ke 10 <br>");

echo("<br>");
// dst....
// mending lu pakai FOR supaya hemat baris code, dan efisien.

for($i = 1; $i <= 10; $i++){
    echo "hari ke $i <br>";
}


// memisahkan bilangan genap dan ganjil menggunakan for:
    for($i = 1; $i <= 10; $i++){
        if($i % 2 == 0){
            echo "bilangan genap $i <br>";
        }else{
            echo"bilangan ganjil $i <br>";
        }
        
    }


?>