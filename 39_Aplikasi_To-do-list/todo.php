<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List App</title>
</head>
<body>
    <h1>Todo List App</h1>

    <form action="">
        <label>Input Tugas hari ini</label>
        <input type="text" name="todo">
        <button type="submit">Tambah</button>
    </form>

    <!-- list -->
     <ul>
        <li>
            <input type="checkbox" name="todo">
            <label>Belajar PHP</label>
            <a href="#">Hapus</a>
        </li>
        <li>
            <input type="checkbox" name="todo">
            <label>Belajar JavaScript</label>
            <a href="#">Hapus</a>
        </li>
        <li>
            <input type="checkbox" name="todo">
            <label>Belajar Laravel</label>
            <a href="#">Hapus</a>
        </li>
     </ul>
</body>
</html>