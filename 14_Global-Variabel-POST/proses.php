<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil input</title>
</head>
<body>
    <h1>Hasil input data mahasewa</h1>
    <br>
    <br>
    <!-- kalau methodnya form pengirimnya POST maka gunaka $_POST -->
     <!-- kalau methodnya form pengirimnya GET maka gunakan $_GET -->
    <h4>Nama : <?php echo $_POST['nama']; ?></h4>
    <h4>Alamat : <?php echo $_POST['alamat']; ?></h4>
    <h4>Jenis Kelamin : <?php echo $_POST['jenis_kelamin']; ?></h4>
    <h4>Status: <?php echo $_POST['sudah_menikah_atau_belum']; ?></h4>
</body>
</html>