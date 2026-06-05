<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM riwayat_ml ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Prediksi ML</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
<div class="card">

<h1>Riwayat Prediksi Machine Learning</h1>

<p class="subtitle">
Daftar hasil prediksi jurusan siswa menggunakan model Random Forest
</p>

<table>
<tr>
    <th>Nama</th>
    <th>MTK</th>
    <th>B. Indonesia</th>
    <th>Pancasila</th>
    <th>IPAS</th>
    <th>Minat</th>
    <th>Prediksi Jurusan</th>
    <th>Waktu</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['matematika']; ?></td>
    <td><?= $row['bahasa_indonesia']; ?></td>
    <td><?= $row['pancasila']; ?></td>
    <td><?= $row['ipas']; ?></td>
    <td><?= $row['minat']; ?></td>
    <td><b><?= $row['prediksi_jurusan']; ?></b></td>
    <td><?= $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>

<br><br>

<div style="text-align:center;">
    <a href="prediksi_ml.php">
        <button>Prediksi Lagi</button>
    </a>

    <a href="index.php">
        <button>Kembali ke Beranda</button>
    </a>
</div>

</div>
</div>

</body>
</html>
