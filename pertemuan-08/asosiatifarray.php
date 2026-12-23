<?php
$mahasiswa = ["Fakhril", "Rani", "Dresta"];
array_pop($mahasiswa);
echo count($mahasiswa) . '<br>'; // 2
echo $mahasiswa[0] . "<br>";
echo $mahasiswa[1] . "<br>";
array_push($mahasiswa, "Adni");
echo count($mahasiswa) . '<br>'; // 3
echo $mahasiswa[0] . "<br>";
echo $mahasiswa[1] . "<br>";
echo $mahasiswa[2] . "<br>";
?>
