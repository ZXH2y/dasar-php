<!-- parsing array GET dan POST
 
kita akan melihat data yang dikirim menggunakan method POST dan GET
dalam bentuk array asosiatif menggunakan fungsi print_r().


-->
<?php 
    print_r($_POST);

    $mahasiswa = [
        'nama' => $_POST['nama'],
        'alamat' => $_POST['alamat'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'sudah_menikah_atau_belum' => $_POST['sudah_menikah_atau_belum']
    ];
    print_r($mahasiswa['jenis_kelamin']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parsing array</title>
</head>
<body>
    <h2>Form Biodata</h2>
    <form  method="POST">
        <input type="text" name="nama" placeholder="Nama Mahasewa">
        <input type="text" name="alamat" placeholder="Alamat Mahasewa">
        <label>jenis kelamin
            <input type="radio" name="jenis_kelamin" value="laki-laki">Laki-laki</input>
            <input type="radio" name="jenis_kelamin" value="perempuan">Perempuan</input>
        </label>

        <label>status</label>
        <select name="sudah_menikah_atau_belum">
            <option value="menikah">Sudah menikah</option>
            <option value="belum menikah">Belum menikah</option>
        </select>
        <button type="submit">kirim data</button>
    </form>
    
</body>
</html>