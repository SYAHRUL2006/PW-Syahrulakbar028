<?php
// MySQLi Object-Oriented
mysqli_report(MYSQLI_REPORT_OFF); // agar connect_error bisa diperiksa manual (PHP 8.1+)

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "dt_kampus"
);

if ($conn->connect_error) {
    echo "Koneksi gagal";
} else {
    echo "Koneksi berhasil";
}
