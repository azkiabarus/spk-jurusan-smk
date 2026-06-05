<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "root",
    "spk_jurusan",
    8889
);

if (!$conn) {
    die("Koneksi gagal");
}

?>