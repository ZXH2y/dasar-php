<?php
// query string get, mengambil data yang ada di key parameter url.

$nama = $_GET['nama'];  // ini akan ambil data dengan katakunci nama=blablabla di url
$alamat = $_GET['alamat']; // ini juga sama.

// contoh di url: /dasar-php/13_Query-string-Get/form.php?nama=alice&alamat=mexico

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Query string get</title>
</head>
<body>
    <form method="get">
        <input type="text" name="nama" placeholder="nama">
        <input type="text" name="alamat" placeholder="alamat">
        <input type="submit" value="Submit">
    </form>

<br>
    <h1>Selamat datang <?php echo $nama; ?></h1>
    <h1>Alamat kamu di: <?php echo $alamat; ?></h1>
</body>
</html>