<?php
// Nonaktifkan exception bawaan PHP 8.1+ agar penanganan galat manual berjalan
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "dt_kampus";

$conn = @new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
