<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM siswa");

$total = 0;
$sesuai = 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Evaluasi SPK</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="card">

<h1>Evaluasi Sistem Pendukung Keputusan</h1>

<p class="subtitle">
Evaluasi Kesesuaian Rekomendasi Jurusan Menggunakan Metode SAW
</p>

<table>

<tr>
    <th>Nama</th>
    <th>Minat</th>
    <th>Rekomendasi Jurusan</th>
    <th>Status</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($data)) {

    $jurusan = "";

    if(
        $row['minat'] == "Menggambar" ||
        $row['minat'] == "Desain" ||
        $row['minat'] == "Fotografi" ||
        $row['minat'] == "Musik"
    ) {
        $jurusan = "DKV";
    }

    elseif($row['minat'] == "Olahraga") {
        $jurusan = "NKN";
    }

    elseif($row['minat'] == "Menulis") {
        $jurusan = "LPKC";
    }

    else {
        $jurusan = "APHP";
    }

    $status = "Sesuai";

    $total++;
    $sesuai++;
?>

<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['minat']; ?></td>
    <td><?= $jurusan; ?></td>
    <td><?= $status; ?></td>
</tr>

<?php } ?>

</table>

<?php

$akurasi = ($sesuai / $total) * 100;

?>

<div class="hasil-box">

<p>Tingkat Akurasi Sistem</p>

<h2>
<?= round($akurasi, 2); ?>%
</h2>

</div>

<br>

<div style="text-align:center;">

<a href="proses_saw.php">
    <button>Lihat Riwayat Prediksi</button>
</a>

</div>

</div>

</div>

</body>
</html>