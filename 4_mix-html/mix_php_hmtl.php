<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mix html</title>
</head>
<body>
    <h1>Hello World</h1>
    
   <marquee>
    <h2 style="color: green;">
        <?php 
        echo "Hello from PHP!";
        echo "<br>";
        $nama = "andri";
        $umur = 20;
        echo "Nama saya $nama dan umur saya $umur tahun";
        ?>
    </h2>
    </marquee>
</body>
</html>