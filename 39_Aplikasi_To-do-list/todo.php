<?php 

    $todos = [];

    if(file_exists('todo.txt')) {
        $file = file_get_contents('todo.txt');
        $todos = unserialize($file);
    }

    // cek apakah ada data yang dikirim dari form
    if(isset($_POST['todo'])){
        $data = $_POST['todo'];

        $todos[] = [
            'todo' => $data,
            'status' => 0
        ];

        
        file_put_contents('todo.txt', serialize($todos));

    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List App</title>
</head>
<body>
    <h1>Todo List App</h1>

    <form method="POST">
        <label>Input Tugas hari ini</label>
        <input type="text" name="todo">
        <button type="submit">Tambah</button>
    </form>

    <!-- list -->
     <ul>
        <?php foreach($todos as $key => $value): ?>
        <li>
            <input type="checkbox" name="todo">
            <label><?php echo $value['todo']; ?></label>
            <a href="#">Hapus</a>
        </li>
        <?php endforeach; ?>
     </ul>
</body>
</html>