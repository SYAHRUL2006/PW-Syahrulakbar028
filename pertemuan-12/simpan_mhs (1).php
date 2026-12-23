<?php
mysqli_report(MYSQLI_REPORT_OFF); // agar pengecekan error di bawah berjalan di PHP 8.1+

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'dt_kampus';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $nim           = trim($_POST['nim'] ?? '');
    $nama          = trim($_POST['nama'] ?? '');
    $prodi         = trim($_POST['prodi'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $alamat        = trim($_POST['alamat'] ?? '');

    $prodi_valid = ['Sistem Informasi', 'Teknik Informatika', 'Bisnis Digital'];
    $jk_valid    = ['L', 'P'];
    if ($nim === '' || $nama === '' || !in_array($prodi, $prodi_valid, true) || !in_array($jenis_kelamin, $jk_valid, true) || $alamat === '') {
        echo 'Data belum lengkap atau tidak valid. <a href="javascript:history.back()">Kembali</a>';
        exit;
    }

    $sql  = 'INSERT INTO t_mahasiswa (nim, nama, prodi, jenis_kelamin, alamat) VALUES (?, ?, ?, ?, ?)';
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die('Gagal menyiapkan query: ' . $conn->error);
    }
    $stmt->bind_param('sssss', $nim, $nama, $prodi, $jenis_kelamin, $alamat);

    if ($stmt->execute()) {
        echo 'Data mahasiswa berhasil disimpan. <a href="input_data.php">Tambah data lagi</a>';
    } else {
        if ($conn->errno === 1062) {
            echo 'NIM sudah terdaftar. <a href="javascript:history.back()">Kembali</a>';
        } else {
            echo 'Gagal menyimpan data: ' . htmlspecialchars($stmt->error, ENT_QUOTES, 'UTF-8');
        }
    }
    $stmt->close();
} else {
    header('Location: input_data.php');
    exit;
}
$conn->close();
