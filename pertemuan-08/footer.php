<?php
$mahasiswa = ["Fakhril", "Rani", "Ika", "Retno", "Dresta"];
echo "Daftar Nama Mahasiswa Setelah :<br>";
echo $mahasiswa[0] . "<br>";
echo $mahasiswa[1] . "<br>";
echo $mahasiswa[2] . "<br>";
echo $mahasiswa[3] . "<br>";
echo $mahasiswa[4] . "<br><br>";

//menambah nilai baru
$mahasiswa[] = "Adni";
// Mengubah nilai array
$mahasiswa[4] = "Tuti";
echo "Daftar Nama Mahasiswa Setelah diperbaharui :<br>";
echo $mahasiswa[0] . "<br>";
echo $mahasiswa[1] . "<br>";
echo $mahasiswa[2] . "<br>";
echo $mahasiswa[3] . "<br>";
echo $mahasiswa[4] . "<br>";
echo $mahasiswa[5] . "<br>";
?>
