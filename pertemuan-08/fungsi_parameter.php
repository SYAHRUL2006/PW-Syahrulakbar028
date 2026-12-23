<?php
$mahasiswa = [
    [
        "nim" => "2310001",
        "nama" => "Fakhril",
        "prodi" => "Sistem Informasi"
    ],
    [
        "nim" => "2310002",
        "nama" => "Rani",
        "prodi" => "Teknik Informatika"
    ],
    [
        "nim" => "2310003",
        "nama" => "Dresta",
        "prodi" => "Bisnis Digital"
    ]
];
foreach ($mahasiswa as $data) {
    echo "NIM: " . $data['nim'] . "<br>";
    echo "Nama: " . $data['nama'] . "<br>";
    echo "Prodi: " . $data['prodi'] . "<br>";
    echo "<hr>";
}
?>
