

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi form</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="nama" placeholder="nama" >
        <input type="text" name="alamat" placeholder="alamat" >
        <input type="submit" value="Submit">
    </form>

    <?php 
        if(isset($_POST['nama'])){
            if(empty($_POST['nama']) || empty($_POST['alamat'])){
                echo "nama atau alamat wajib di isi!";
            }else{
                echo "halo! " . $_POST['nama'] . " dari " . $_POST['alamat'];
            }
        }
        ?>

<br>

</body>
</html>