<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <!-- belajar cara membuat form dan input type apa saja yang bisa di buat -->

    <form action="proses.php" method="post">
        <input type="text" name="nama_user" placeholder="Nama User">
        <input type="text" name="alamat" placeholder="Alamat">
        <input type="number" name="umur" placeholder="Umur">

        <textarea name="deskripsi" id="" placeholder="Deskripsi"></textarea>

        <input type="password" placeholder="masuukan password mu">

        <input type="date">

        <input type="button" value="submit">


        <input type="radio" name="bahasa" value="indonesia">Indonesia <br>
        <input type="radio" name="bahasa" value="english">English <br>
        <input type="radio" name="bahasa" value="jepang">Jepang <br>

        <input type="checkbox" name="bahasa" value="indonesia">apel <br>
        <input type="checkbox" name="bahasa" value="english">jeruk <br>
        <input type="checkbox" name="bahasa" value="jepang">mangga <br>

 
        <input type="file">

        
        <button type="submit">kirim</button>

        <select name="provinsi" id="">
            <option value="sulawesi selatan">sulawesi selatan</option>
            <option value="sulawesi utara">sulawesi utara</option>
            <option value="sulawesi tengah">sulawesi tengah</option>
        </select>

    </form>
</body>
</html>