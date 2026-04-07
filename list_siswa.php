<?php
    require_once "db_siswa.php";
    $sql = "SELECT * FROM students";
    $data = mysqli_query($db_siswa, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Siswa</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Address</th>
        </tr>
        <?php
            while($x = mysqli_fetch_assoc($data)){
        ?>
        <tr>
            <td><?php echo $x['id']?></td>
            <td><?php echo $x['name']?></td>
            <td><?php echo $x['adress']?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>