<?php
include 'koneksi.php';

if(isset($_POST['upload'])) {

    $file = $_FILES['file_csv']['tmp_name'];

    $handle = fopen($file, "r");

    while(($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

        $nama = $data[0];
        $matematika = $data[1];
        $bahasa_indonesia = $data[2];
        $pancasila = $data[3];
        $ipas = $data[4];
        $minat = $data[5];

        mysqli_query($conn, "INSERT INTO siswa
        (nama, matematika, bahasa_indonesia, pancasila, ipas, minat)

        VALUES

        ('$nama', '$matematika', '$bahasa_indonesia', '$pancasila', '$ipas', '$minat')
        ");
    }

    fclose($handle);

    header("Location: proses_saw.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload CSV</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="card">

<h1>Upload Data CSV</h1>

<p class="subtitle">
Upload file CSV data siswa untuk diproses otomatis
</p>

<form method="POST" enctype="multipart/form-data">

<label>Pilih File CSV</label>

<input type="file" name="file_csv" required>

<br><br>

<div style="text-align:center;">

<button type="submit" name="upload">
    Upload & Proses Data
</button>

</div>

</form>

</div>

</div>

</body>
</html>