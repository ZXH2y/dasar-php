<?php
// fungsi php untuk:

// membuat dan mengisi file
file_put_contents("namaFile.txt","isi filenya bla bal bla");

// membaca isi file
file_get_contents("namaFile.txt");

//  tambahkan FILE_APPEND kalau mau isinya nggak di overwrite/timpah, kalau ga mau yaa ga usah

$pesan = "Halo kamu yang lagi struggle di sana!!!";
file_put_contents("kata-kata.txt", $pesan ,FILE_APPEND);

$isi_file = file_get_contents("kata-kata.txt");
echo $isi_file;


?>