<?php
require 'data.php';
require 'fungsi.php';
?>
<h2>Data Nilai Mahasiswa</h2>
<?php
foreach ($mahasiswa as $data) {
    $grade = tentukanGrade($data['nilai']);

    echo "Nama: " . $data['nama'] . "<br>";
    echo "Nilai: " . $data['nilai'] . "<br>";
    echo "Grade: " . $grade . "<hr>";
}
?>
