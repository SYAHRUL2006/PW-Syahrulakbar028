<?php
$mahasiswa = [
    "nim" => "2310001",
    "nama" => "Fakhril",
    "prodi" => "Sistem Informasi",
    "nilai" => 85
];
echo "<h3>Data Mahasiswa</h3>";
foreach ($mahasiswa as $key => $nilai) {
    echo $key . ": " . $nilai . "<br>";
}
?>
