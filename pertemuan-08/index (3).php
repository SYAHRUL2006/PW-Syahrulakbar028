<?php
// Latihan: fungsi dengan 3 parameter ($nama, $nilai, $batasLulus)
// Range nilai : 90-100 = A, 70-89 = B, 55-69 = C, 0-54 = D
// Status      : 55 ke atas = Lulus, di bawah 55 = Tidak Lulus
function tampilkanMahasiswa($nama, $nilai, $batasLulus)
{
    // Menentukan grade
    if ($nilai >= 90) {
        $grade = "A";
    } elseif ($nilai >= 70) {
        $grade = "B";
    } elseif ($nilai >= 55) {
        $grade = "C";
    } else {
        $grade = "D";
    }

    // Menentukan status
    if ($nilai >= $batasLulus) {
        $status = "Lulus";
    } else {
        $status = "Tidak Lulus";
    }

    echo "Nama Mahasiswa: " . $nama . "<br>";
    echo "Grade: " . $grade . "<br>";
    echo "Status: " . $status . "<br>";
    echo "<hr>";
}

tampilkanMahasiswa("Fakhril", 90, 55);
tampilkanMahasiswa("Rani", 72, 55);
tampilkanMahasiswa("Retno", 40, 55);
?>
