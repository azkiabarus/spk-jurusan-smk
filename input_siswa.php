<?php
include 'koneksi.php';

$hasil_csv = [];

function nilaiMinat($minat) {
    if($minat == "Menggambar") return 90;
    elseif($minat == "Desain") return 95;
    elseif($minat == "Fotografi" || $minat == "Fotografer") return 85;
    elseif($minat == "Musik") return 80;
    elseif($minat == "Menulis" || $minat == "Membaca") return 75;
    elseif($minat == "Olahraga" || $minat == "Sepakbola" || $minat == "Futsal" || $minat == "Berenang" || $minat == "Bersepeda") return 85;
    elseif($minat == "Alam" || $minat == "Berkebun" || $minat == "Pertanian" || $minat == "Tanaman" || $minat == "Jalan-jalan") return 80;
    elseif($minat == "Kesehatan" || $minat == "Caregiver") return 80;
    else return 65;
}

function rekomendasiJurusan($minat) {
    if($minat == "Menggambar" || $minat == "Desain" || $minat == "Fotografi" || $minat == "Fotografer" || $minat == "Musik") {
        return "DKV";
    }
    elseif($minat == "Olahraga" || $minat == "Sepakbola" || $minat == "Futsal" || $minat == "Berenang" || $minat == "Bersepeda") {
        return "NKN";
    }
    elseif($minat == "Menulis" || $minat == "Membaca" || $minat == "Kesehatan" || $minat == "Caregiver") {
        return "LPKC";
    }
    else {
        return "APHP";
    }
}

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
        $matematika = $data[1];
        $bahasa_indonesia = $data[2];
        $pancasila = $data[3];
        $ipas = $data[4];
        $minat = $data[5];

        mysqli_query($conn, "INSERT INTO siswa
        (nama, matematika, bahasa_indonesia, pancasila, ipas, minat)
        VALUES
        ('$nama', '$matematika', '$bahasa_indonesia', '$pancasila', '$ipas', '$minat')");

        $nilai_minat = nilaiMinat($minat);

        $hasil =
        ($matematika * 0.25) +
        ($bahasa_indonesia * 0.20) +
        ($pancasila * 0.15) +
        ($ipas * 0.25) +
        ($nilai_minat * 0.15);

        $jurusan = rekomendasiJurusan($minat);

        $hasil_csv[] = [
            "nama" => $nama,
            "matematika" => $matematika,
            "bahasa_indonesia" => $bahasa_indonesia,
            "pancasila" => $pancasila,
            "ipas" => $ipas,
            "minat" => $minat,
            "nilai_minat" => $nilai_minat,
            "hasil" => $hasil,
            "jurusan" => $jurusan
        ];

        $baris++;
    }

    fclose($handle);
}

if(isset($_POST['simpan_manual'])) {
    $nama = $_POST['nama'];
    $matematika = $_POST['matematika'];
    $bahasa_indonesia = $_POST['bahasa_indonesia'];
    $pancasila = $_POST['pancasila'];
    $ipas = $_POST['ipas'];
    $minat = $_POST['minat'];

    mysqli_query($conn, "INSERT INTO siswa 
    (nama, matematika, bahasa_indonesia, pancasila, ipas, minat)
    VALUES
    ('$nama', '$matematika', '$bahasa_indonesia', '$pancasila', '$ipas', '$minat')");

    $id_terakhir = mysqli_insert_id($conn);

    header("Location: hasil_prediksi.php?id=$id_terakhir");
    exit;
}

$total = count($hasil_csv);
$dkv = $nkn = $aphp = $lpkc = 0;

foreach($hasil_csv as $row) {
    if($row['jurusan'] == "DKV") $dkv++;
    if($row['jurusan'] == "NKN") $nkn++;
    if($row['jurusan'] == "APHP") $aphp++;
    if($row['jurusan'] == "LPKC") $lpkc++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Data SAW</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="saw-page">

    <h1>Sistem Pendukung Keputusan Penentuan Jurusan Siswa SMK</h1>
    <p class="subtitle">Prediksi jurusan menggunakan metode SAW berdasarkan nilai akademik dan minat siswa</p>

    <div class="form-grid">

        <div class="card">
            <h3>Upload Data via CSV</h3>
            <p>Unggah file CSV untuk memasukkan banyak data siswa sekaligus.</p>

            <form method="POST" enctype="multipart/form-data">
                <label>Pilih File CSV</label>
                <input type="file" name="file_csv" accept=".csv" required>

                <br><br>

                <button type="submit" name="upload_csv">
                    Upload & Proses Data
                </button>
            </form>
        </div>

        <div class="card">
            <h3>Form Input Manual</h3>

            <form method="POST">
                <label>Nama Lengkap Siswa</label>
                <input type="text" name="nama" placeholder="Contoh: Ade Delta Santoso" required>

                <label>Nilai Matematika</label>
                <input type="number" name="matematika" placeholder="0-100" required>

                <label>Nilai Bahasa Indonesia</label>
                <input type="number" name="bahasa_indonesia" placeholder="0-100" required>

                <label>Nilai Pendidikan Pancasila</label>
                <input type="number" name="pancasila" placeholder="0-100" required>

                <label>Nilai IPAS</label>
                <input type="number" name="ipas" placeholder="0-100" required>

                <label>Minat Siswa</label>
                <select name="minat" required>
                    <option value="">-- Pilih Minat --</option>
                    <option value="Menggambar">Menggambar</option>
                    <option value="Desain">Desain</option>
                    <option value="Fotografi">Fotografi</option>
                    <option value="Musik">Musik</option>
                    <option value="Menulis">Menulis</option>
                    <option value="Olahraga">Olahraga</option>
                </select>

                <br><br>

                <button type="submit" name="simpan_manual">
                    Proses Prediksi
                </button>
            </form>
        </div>

    </div>

    <?php if(count($hasil_csv) > 0) { ?>

    <div class="dashboard-cards saw-cards">
        <div class="stat-card light-stat"><p>Total Data</p><h2><?= $total; ?> Siswa</h2></div>
        <div class="stat-card light-stat"><p>DKV</p><h2><?= $dkv; ?> Siswa</h2></div>
        <div class="stat-card light-stat"><p>NKN</p><h2><?= $nkn; ?> Siswa</h2></div>
        <div class="stat-card light-stat"><p>APHP</p><h2><?= $aphp; ?> Siswa</h2></div>
        <div class="stat-card light-stat"><p>LPKC</p><h2><?= $lpkc; ?> Siswa</h2></div>
    </div>

    <div class="card result-card">

        <h3>Hasil Prediksi CSV yang Baru Diupload</h3>

        <table>
            <tr>
                <th>Nama</th>
                <th>MTK</th>
                <th>B. Indonesia</th>
                <th>Pancasila</th>
                <th>IPAS</th>
                <th>Minat</th>
                <th>Nilai Minat</th>
                <th>Hasil SAW</th>
                <th>Rekomendasi Jurusan</th>
            </tr>

            <?php foreach($hasil_csv as $row) { ?>
            <tr>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['matematika']; ?></td>
                <td><?= $row['bahasa_indonesia']; ?></td>
                <td><?= $row['pancasila']; ?></td>
                <td><?= $row['ipas']; ?></td>
                <td><?= $row['minat']; ?></td>
                <td><?= $row['nilai_minat']; ?></td>
                <td><?= round($row['hasil'], 2); ?></td>
                <td><b><?= $row['jurusan']; ?></b></td>
            </tr>
            <?php } ?>
        </table>

    </div>

    <?php } ?>

    <br><br>

    <div style="text-align:center;">
        <a href="proses_saw.php">
            <button>Lihat Riwayat Prediksi</button>
        </a>

        <a href="index.php">
            <button>Kembali ke Beranda</button>
        </a>
    </div>

</div>

</body>
</html>