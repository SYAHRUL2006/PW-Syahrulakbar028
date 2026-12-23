<?php
// Membuat array asosiatif
$mahasiswa = [
    "nim"   => "2310001",
    "nama"  => "Andi",
    "prodi" => "Sistem Informasi",
    "nilai" => 85
];
// Menampilkan data mahasiswa
echo "Data Mahasiswa<br>";
echo "NIM: " . $mahasiswa['nim'] . "<br>";
echo "Nama: " . $mahasiswa['nama'] . "<br>";
echo "Prodi: " . $mahasiswa['prodi'] . "<br>";
echo "Nilai: " . $mahasiswa['nilai'] . "<br>";
// Mengubah nilai
$mahasiswa['nilai'] = 90;
// Menambahkan data baru
$mahasiswa['semester'] = 3;
echo "<br>Setelah diperbarui:<br>";
echo "Nilai: " . $mahasiswa['nilai'] . "<br>";
echo "Semester: " . $mahasiswa['semester'];
?>
