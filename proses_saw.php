<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM siswa");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Proses SAW</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
<div class="card">

<h1>Sistem Pendukung Keputusan Penentuan Jurusan Siswa SMK</h1>

<p class="subtitle">
Riwayat Hasil Prediksi Menggunakan Metode SAW
</p>

<table border="1" cellpadding="10">

<tr>
    <th>Nama</th>
    <th>MTK</th>
    <th>Bindo</th>
    <th>Pancasila</th>
    <th>IPAS</th>
    <th>Minat</th>
    <th>Nilai Minat</th>
    <th>Hasil SAW</th>
    <th>Rekomendasi Jurusan</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($data)) {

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

($row['matematika'] * 0.25) +
($row['bahasa_indonesia'] * 0.20) +
($row['pancasila'] * 0.15) +
($row['ipas'] * 0.25) +
($nilai_minat * 0.15);
?>

<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['matematika']; ?></td>
    <td><?= $row['bahasa_indonesia']; ?></td>
    <td><?= $row['pancasila']; ?></td>
    <td><?= $row['ipas']; ?></td>
    <td><?= $row['minat']; ?></td>
    <td><?= $nilai_minat; ?></td>
    <td><?= round($hasil, 2); ?></td>
    <td><?= $jurusan; ?></td>
</tr>

<?php } ?>

</table>

<br><br>

<div style="text-align:center;">

<a href="input_siswa.php">
    <button>Prediksi Lagi</button>
</a>

</div>

</div>
</div>

</body>
</html>