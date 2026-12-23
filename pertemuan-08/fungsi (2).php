<?php
// SETELAH DIPERBAIKI
// Perbaikan: tambahkan key 'prodi' pada array $mahasiswa
$mahasiswa = [
    "nama" => "Andi",
    "nilai" => 85,
    "prodi" => "Sistem Informasi"
];
function tampilkanData($data)
{
    echo "Nama: " . $data['nama'] . "<br>";
    echo "Nilai: " . $data['nilai'] . "<br>";
    echo "Prodi: " . $data['prodi'] . "<br>";
}
tampilkanData($mahasiswa);
?>
