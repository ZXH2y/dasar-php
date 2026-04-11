<?php
//  nestesd if itu intinya ada kondisi di dalam kondisi(if didalam if).


$umur = 18;
$status = "pengangguran";

if($umur <= 17){
    if($status == "pelajar"){
        echo "dapat diskon seragam";
    }else{
        echo "$status , gak dapet diskon mpruy";
    }
}else{
    echo "umur $umur, udah tuak Gak dapet diskon";    
}
?>
