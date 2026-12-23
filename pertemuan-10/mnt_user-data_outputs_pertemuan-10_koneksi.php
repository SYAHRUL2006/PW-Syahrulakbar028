<?php
// MySQLi Procedural
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "dt_kampus"
);

if ($conn) {
    echo "Koneksi berhasil";
} else {
    echo "Koneksi gagal";
}
