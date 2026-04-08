<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasewa</title>
</head>
<body>

<!-- belajar pengiriman data dengan method POST, datanya nggak terlihat di URL -->
 <!-- global variabel disini adalah $_POST -->
    <form action="proses.php" method="POST">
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