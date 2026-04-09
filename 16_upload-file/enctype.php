<?php 
    // fungsi isset() mengecek apakah ada kata 'upload' di URL, kalau ada berarti sudah di set, dan code di dalamnya akan di jalankan

    if(isset($_POST['upload'])){
        // ambil informasi file $_FILES
        $nama_file = $_FILES['foto']['name'];
        $tmp_file = $_FILES['foto']['tmp_name'];

        $folder = "uploads/" . $nama_file;

        // kalau folder belum ada, bikin
        if(!is_dir('uploads')){
            mkdir('uploads', 0777, true);
        }
            
        move_uploaded_file($tmp_file, $folder);
        echo "Upload berhasil! file tersimpan di: " . $folder;
    };





?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File</title>
</head>
<body>
    <!-- /**

     * enctype="multipart/form-data" memberi tahu browser bahwa form
     * akan mengirim file sehingga data dikirim dalam format yang tepat.

     */ -->

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="nama">
        <input type="text" name="alamat" placeholder="alamat">

        <input type="file" name="foto">


        <button type="submit" name="upload">Upload</button>

    </form>

</body>
</html>