<!DOCTYPE html>
<html>
<head>
    <title>SPK Jurusan SMK</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="hero">

    <div class="hero-text">

        <span class="badge">APLIKASI WEB SPK</span>

        <h1>
            Sistem Pendukung Keputusan Penentuan Jurusan Siswa SMK
        </h1>

        <p>
            SMKN 13 Malang — Metode SAW dan Machine Learning
        </p>

        <div class="button-group">
            <a href="input_siswa.php">
                <button>Prediksi dengan SAW</button>
            </a>

            <a href="prediksi_ml.php">
                <button>Prediksi dengan ML</button>
            </a>
        </div>

    </div>

</div>

<div class="tentang">

    <h2>Tentang Aplikasi Ini</h2>

    <p>
        Aplikasi ini digunakan untuk membantu memberikan rekomendasi jurusan siswa SMK berdasarkan nilai akademik dan minat siswa. Sistem ini menyediakan dua pendekatan, yaitu metode SAW sebagai metode Sistem Pendukung Keputusan berbasis pembobotan, serta Machine Learning untuk melakukan prediksi jurusan berdasarkan pola data siswa.
    </p>

</div>

<div class="alur">

    <h2>Alur Penggunaan Sistem</h2>

    <div class="card-container">

        <div class="card">
            <h3>1. Input Data</h3>
            <p>
                Pengguna memasukkan nilai akademik dan minat siswa secara manual atau melalui file CSV.
            </p>
        </div>

        <div class="card">
            <h3>2. Proses Perhitungan</h3>
            <p>
                Sistem memproses data menggunakan metode SAW atau model Machine Learning Random Forest.
            </p>
        </div>

        <div class="card">
            <h3>3. Hasil Jurusan</h3>
            <p>
                Sistem menampilkan hasil rekomendasi jurusan yang sesuai berdasarkan data siswa.
            </p>
        </div>

    </div>

</div>

</body>
</html>