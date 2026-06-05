<?php
include 'koneksi.php';

$hasil_manual = null;
$hasil_csv = [];

function prediksiML($data) {
    $json_data = json_encode($data);

    $ch = curl_init("http://127.0.0.1:8000/prediksi");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

function nilaiMinat($minat) {

    if($minat == "Menggambar") return 90;

    elseif($minat == "Desain") return 95;

    elseif($minat == "Fotografer" || $minat == "Fotografi") return 85;

    elseif($minat == "Musik") return 80;

    elseif($minat == "Menulis" || $minat == "Membaca") return 75;

    elseif($minat == "Olahraga" || $minat == "Sepakbola" || $minat == "Futsal" || $minat == "Berenang") return 85;

    elseif($minat == "Alam" || $minat == "Pertanian" || $minat == "Tanaman" || $minat == "Berkebun") return 80;

    elseif($minat == "Kesehatan" || $minat == "Caregiver") return 80;

    else return 65;
}

function rekomendasiSAW($minat) {
    if($minat == "Menggambar" || $minat == "Desain" || $minat == "Fotografer" || $minat == "Fotografi" || $minat == "Musik") {
        return "DKV";
    } elseif($minat == "Olahraga" || $minat == "Sepakbola" || $minat == "Futsal" || $minat == "Berenang") {
        return "NKN";
    } elseif($minat == "Menulis" || $minat == "Membaca" || $minat == "Kesehatan" || $minat == "Caregiver") {
        return "LPKC";
    } else {
        return "APHP";
    }
}

function hitungSAW($matematika, $bahasa_indonesia, $pancasila, $ipas, $minat) {
    $nilai_minat = nilaiMinat($minat);

    $skor_saw =
    ($matematika * 0.25) +
    ($bahasa_indonesia * 0.20) +
    ($pancasila * 0.15) +
    ($ipas * 0.25) +
    ($nilai_minat * 0.15);

    return $skor_saw / 100;
}

// INPUT MANUAL
if(isset($_POST['prediksi_manual'])) {

    $nama = $_POST['nama'];

    $input_api = [
        "matematika" => (int)$_POST['matematika'],
        "bahasa_indonesia" => (int)$_POST['bahasa_indonesia'],
        "pancasila" => (int)$_POST['pancasila'],
        "ipas" => (int)$_POST['ipas'],
        "minat" => $_POST['minat']
    ];

    $hasil = prediksiML($input_api);

    $jurusan_ml = $hasil['prediksi_jurusan'];
    $skor_ml = $hasil['skor_ml'] / 100;

    $skor_saw = hitungSAW(
        $input_api['matematika'],
        $input_api['bahasa_indonesia'],
        $input_api['pancasila'],
        $input_api['ipas'],
        $input_api['minat']
    );

    $jurusan_saw = rekomendasiSAW($input_api['minat']);

    mysqli_query($conn, "INSERT INTO riwayat_ml
    (nama, matematika, bahasa_indonesia, pancasila, ipas, minat, prediksi_jurusan)
    VALUES
    ('$nama', '{$input_api['matematika']}', '{$input_api['bahasa_indonesia']}', '{$input_api['pancasila']}', '{$input_api['ipas']}', '{$input_api['minat']}', '$jurusan_ml')");

    $hasil_manual = [
        "nama" => $nama,
        "matematika" => $input_api['matematika'],
        "bahasa_indonesia" => $input_api['bahasa_indonesia'],
        "pancasila" => $input_api['pancasila'],
        "ipas" => $input_api['ipas'],
        "minat" => $input_api['minat'],
        "jurusan_ml" => $jurusan_ml,
        "skor_ml" => $skor_ml,
        "jurusan_saw" => $jurusan_saw,
        "skor_saw" => $skor_saw
    ];
}

// UPLOAD CSV
if(isset($_POST['upload_csv'])) {

    $file = $_FILES['file_csv']['tmp_name'];
    $handle = fopen($file, "r");
    $baris = 0;

    while(($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

        if($baris == 0 && strtolower($data[0]) == "nama") {
            $baris++;
            continue;
        }

        $nama = $data[0];

        $input_api = [
            "matematika" => (int)$data[1],
            "bahasa_indonesia" => (int)$data[2],
            "pancasila" => (int)$data[3],
            "ipas" => (int)$data[4],
            "minat" => $data[5]
        ];

        $hasil = prediksiML($input_api);

        $jurusan_ml = $hasil['prediksi_jurusan'];
        $skor_ml = $hasil['skor_ml'] / 100;

        $skor_saw = hitungSAW(
            $input_api['matematika'],
            $input_api['bahasa_indonesia'],
            $input_api['pancasila'],
            $input_api['ipas'],
            $input_api['minat']
        );

        $jurusan_saw = rekomendasiSAW($input_api['minat']);

        mysqli_query($conn, "INSERT INTO riwayat_ml
        (nama, matematika, bahasa_indonesia, pancasila, ipas, minat, prediksi_jurusan)
        VALUES
        ('$nama', '{$input_api['matematika']}', '{$input_api['bahasa_indonesia']}', '{$input_api['pancasila']}', '{$input_api['ipas']}', '{$input_api['minat']}', '$jurusan_ml')");

        $hasil_csv[] = [
            "nama" => $nama,
            "matematika" => $input_api['matematika'],
            "bahasa_indonesia" => $input_api['bahasa_indonesia'],
            "pancasila" => $input_api['pancasila'],
            "ipas" => $input_api['ipas'],
            "minat" => $input_api['minat'],
            "jurusan_ml" => $jurusan_ml,
            "skor_ml" => $skor_ml,
            "jurusan_saw" => $jurusan_saw,
            "skor_saw" => $skor_saw
        ];

        $baris++;
    }

    fclose($handle);
}

$total_prediksi = count($hasil_csv);
$jumlah_dkv = 0;
$jumlah_nkn = 0;
$jumlah_aphp = 0;
$jumlah_lpkc = 0;

foreach($hasil_csv as $row) {
    if($row['jurusan_ml'] == "DKV") $jumlah_dkv++;
    if($row['jurusan_ml'] == "NKN") $jumlah_nkn++;
    if($row['jurusan_ml'] == "APHP") $jumlah_aphp++;
    if($row['jurusan_ml'] == "LPKC") $jumlah_lpkc++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prediksi Jurusan ML</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="saw-page">
    
    <div class="ml-header">
        <h1>Prediksi Jurusan Menggunakan Machine Learning</h1>
        <p>Sistem prediksi jurusan siswa SMK berbasis Random Forest</p>
    </div>

    <div class="form-grid">

        <div class="card">
            <h3>Upload CSV</h3>
            <p>Upload file CSV untuk memprediksi banyak siswa sekaligus.</p>

            <form method="POST" enctype="multipart/form-data">
                <label>Pilih File CSV</label>
                <input type="file" name="file_csv" accept=".csv" required>

                <br><br>

                <button type="submit" name="upload_csv">
                    Upload & Prediksi
                </button>
            </form>
        </div>

        <div class="card">
            <h3>Input Manual</h3>

            <form method="POST">

                <label>Nama Siswa</label>
                <input type="text" name="nama" required>

                <label>Nilai Matematika</label>
                <input type="number" name="matematika" required>

                <label>Nilai Bahasa Indonesia</label>
                <input type="number" name="bahasa_indonesia" required>

                <label>Nilai Pendidikan Pancasila</label>
                <input type="number" name="pancasila" required>

                <label>Nilai IPAS</label>
                <input type="number" name="ipas" required>

                <label>Minat Siswa</label>
                <select name="minat" required>
                    <option value="">-- Pilih Minat --</option>
                    <option value="Menggambar">Menggambar</option>
                    <option value="Desain">Desain</option>
                    <option value="Fotografer">Fotografer</option>
                    <option value="Musik">Musik</option>
                    <option value="Sepakbola">Sepakbola</option>
                    <option value="Futsal">Futsal</option>
                    <option value="Olahraga">Olahraga</option>
                    <option value="Berenang">Berenang</option>
                    <option value="Alam">Alam</option>
                    <option value="Pertanian">Pertanian</option>
                    <option value="Tanaman">Tanaman</option>
                    <option value="Berkebun">Berkebun</option>
                    <option value="Menulis">Menulis</option>
                    <option value="Membaca">Membaca</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Caregiver">Caregiver</option>
                </select>

                <br><br>

                <button type="submit" name="prediksi_manual">
                    Prediksi Jurusan
                </button>

            </form>
        </div>

    </div>

    <?php if($hasil_manual != null) { ?>

    <div class="dashboard-cards">
        <div class="stat-card light-stat">
            <p>Metode</p>
            <h2>Random Forest</h2>
        </div>

        <div class="stat-card light-stat">
            <p>Skor ML</p>
            <h2><?= number_format($hasil_manual['skor_ml'], 3); ?></h2>
        </div>

        <div class="stat-card light-stat">
            <p>Skor SAW</p>
            <h2><?= number_format($hasil_manual['skor_saw'], 3); ?></h2>
        </div>

        <div class="stat-card light-stat">
            <p>Prediksi ML</p>
            <h2><?= $hasil_manual['jurusan_ml']; ?></h2>
        </div>

        <div class="stat-card light-stat">
            <p>Rekomendasi SAW</p>
            <h2><?= $hasil_manual['jurusan_saw']; ?></h2>
        </div>
    </div>

    <div class="card result-card">

        <h3>Hasil Prediksi Siswa</h3>

        <div class="result-highlight">
            <p>Prediksi Machine Learning</p>
            <h2><?= $hasil_manual['jurusan_ml']; ?></h2>
            <p>Skor ML: <?= number_format($hasil_manual['skor_ml'], 3); ?></p>
        </div>

        <table>
            <tr><th>Nama</th><td><?= $hasil_manual['nama']; ?></td></tr>
            <tr><th>Matematika</th><td><?= $hasil_manual['matematika']; ?></td></tr>
            <tr><th>Bahasa Indonesia</th><td><?= $hasil_manual['bahasa_indonesia']; ?></td></tr>
            <tr><th>Pendidikan Pancasila</th><td><?= $hasil_manual['pancasila']; ?></td></tr>
            <tr><th>IPAS</th><td><?= $hasil_manual['ipas']; ?></td></tr>
            <tr><th>Minat</th><td><?= $hasil_manual['minat']; ?></td></tr>
            <tr><th>Prediksi ML</th><td><b><?= $hasil_manual['jurusan_ml']; ?></b></td></tr>
            <tr><th>Skor ML</th><td><?= number_format($hasil_manual['skor_ml'], 3); ?></td></tr>
            <tr><th>Rekomendasi SAW</th><td><b><?= $hasil_manual['jurusan_saw']; ?></b></td></tr>
            <tr><th>Skor SAW</th><td><?= number_format($hasil_manual['skor_saw'], 3); ?></td></tr>
        </table>

    </div>

    <?php } ?>

    <?php if(count($hasil_csv) > 0) { ?>

    <div class="dashboard-cards">
        <div class="stat-card light-stat">
            <p>Total Data</p>
            <h2><?= $total_prediksi; ?> Siswa</h2>
        </div>

        <div class="stat-card light-stat">
            <p>DKV</p>
            <h2><?= $jumlah_dkv; ?> Siswa</h2>
        </div>

        <div class="stat-card light-stat">
            <p>NKN</p>
            <h2><?= $jumlah_nkn; ?> Siswa</h2>
        </div>

        <div class="stat-card light-stat">
            <p>APHP</p>
            <h2><?= $jumlah_aphp; ?> Siswa</h2>
        </div>

        <div class="stat-card light-stat">
            <p>LPKC</p>
            <h2><?= $jumlah_lpkc; ?> Siswa</h2>
        </div>
    </div>

    <div class="card" style="margin-top:40px;">

        <h3>Perbandingan Hasil Prediksi ML dan SAW</h3>

        <table>
            <tr>
                <th>Nama</th>
                <th>MTK</th>
                <th>B. Indonesia</th>
                <th>Pancasila</th>
                <th>IPAS</th>
                <th>Minat</th>
                <th>Prediksi ML</th>
                <th>Skor ML</th>
                <th>Rekomendasi SAW</th>
                <th>Skor SAW</th>
            </tr>

            <?php foreach($hasil_csv as $row) { ?>
            <tr>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['matematika']; ?></td>
                <td><?= $row['bahasa_indonesia']; ?></td>
                <td><?= $row['pancasila']; ?></td>
                <td><?= $row['ipas']; ?></td>
                <td><?= $row['minat']; ?></td>
                <td><b><?= $row['jurusan_ml']; ?></b></td>
                <td>
                    <span style="color:#22c55e;font-weight:700;">
                        <?= number_format($row['skor_ml'], 3); ?>
                    </span>
                </td>
                <td><b><?= $row['jurusan_saw']; ?></b></td>
                <td><?= number_format($row['skor_saw'], 3); ?></td>
            </tr>
            <?php } ?>
        </table>

    </div>

    <?php } ?>

    <br><br>

    <div style="text-align:center;">
        <a href="riwayat_ml.php">
            <button>Lihat Riwayat ML</button>
        </a>

        <a href="index.php">
            <button>Kembali ke Beranda</button>
        </a>
    </div>

</div>

</body>
</html>