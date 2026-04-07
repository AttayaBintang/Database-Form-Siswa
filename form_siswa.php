<?php
require_once "db_siswa.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $adress = $_POST['adress'];
    $sql = "INSERT INTO students(name, adress) VALUES('$name', '$adress')";
    mysqli_query($db_siswa, $sql);
    echo "BERHASIL";
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM SISWA</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="name" id="" placeholder="Masukan nama" required>
        <input type="text" name="adress" placeholder="Masukan kelas" required>
        <button type="submit">SUBMIT</button>
    </form>
</body>
</html>