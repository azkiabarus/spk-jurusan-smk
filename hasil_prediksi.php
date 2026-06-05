<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

$nilai_minat = 0;

if($row['minat'] == "Menggambar") {
    $nilai_minat = 90;
}

elseif($row['minat'] == "Desain") {
    $nilai_minat = 95;
}

elseif($row['minat'] == "Fotografi") {
    $nilai_minat = 85;
}

elseif($row['minat'] == "Musik") {
    $nilai_minat = 80;
}

elseif($row['minat'] == "Menulis") {
    $nilai_minat = 75;
}

elseif($row['minat'] == "Olahraga") {
    $nilai_minat = 70;
}

$hasil =
($row['matematika'] * 0.25) +
($row['bahasa_indonesia'] * 0.20) +
($row['pancasila'] * 0.15) +
($row['ipas'] * 0.25) +
($nilai_minat * 0.15);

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

?>

<!DOCTYPE html>
<html>
<head>
    <h1>Sistem Pendukung Keputusan Penentuan Jurusan Siswa SMK</h1>

<p class="subtitle">
Hasil Prediksi Jurusan Menggunakan Metode SAW
</p>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="card">

<h1>Hasil Prediksi Jurusan</h1>

<table border="1" cellpadding="10">

<tr>
    <th>Nama</th>
    <td><?= $row['nama']; ?></td>
</tr>

<tr>
    <th>Matematika</th>
    <td><?= $row['matematika']; ?></td>
</tr>

<tr>
    <th>Bahasa Indonesia</th>
    <td><?= $row['bahasa_indonesia']; ?></td>
</tr>

<tr>
    <th>Pancasila</th>
    <td><?= $row['pancasila']; ?></td>
</tr>

<tr>
    <th>IPAS</th>
    <td><?= $row['ipas']; ?></td>
</tr>

<tr>
    <th>Minat</th>
    <td><?= $row['minat']; ?></td>
</tr>

<tr>
    <th>Nilai SAW</th>
    <td><?= round($hasil, 2); ?></td>
</tr>

<tr>
    <th>Rekomendasi Jurusan</th>
    <td>
        <strong><?= $jurusan; ?></strong>
    </td>
</tr>

</table>
 
<br>

<a href="input_siswa.php">
    <button>Prediksi Lagi</button>
</a>

<a href="proses_saw.php">
    <button>Lihat Semua Riwayat</button>
</a>

</div>

</div>

</body>
</html>