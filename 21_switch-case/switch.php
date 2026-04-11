<?php
// switch case mirip dengan if else, namun bedanya switch case lebih cocok untuk pengecekan nilai yang spesifik.

$nilai = "D";

switch($nilai){
    case 'A':
        echo "NIlai anda sangat memuaskan";
        break;
    case 'B':
        echo "Nilai anda bagus";
        break;
    case 'C':
        echo "Nilai anda cukup aja";
        break;
    default:
        echo "Nilai ada tidak terdapat di database";
        break;
    
}

?>