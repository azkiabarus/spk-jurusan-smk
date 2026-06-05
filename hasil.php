<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

    <h1>Data Siswa</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>Nama</th>
            <th>Matematika</th>
            <th>Bahasa Indonesia</th>
            <th>Pancasila</th>
            <th>IPAS</th>
            <th>Minat</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($data)) { ?>

        <tr>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['matematika']; ?></td>
            <td><?= $row['bahasa_indonesia']; ?></td>
            <td><?= $row['pancasila']; ?></td>
            <td><?= $row['ipas']; ?></td>
            <td><?= $row['minat']; ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>