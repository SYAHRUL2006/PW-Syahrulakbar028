<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 1 - Nilai Akhir</title>
    <style>
        body { font-family: Segoe UI, Arial, sans-serif; background: #0f172a; color: #e2e8f0; padding: 40px; }
        .kotak { max-width: 560px; margin: auto; background: #1e293b; border: 1px solid #334155; border-radius: 14px; padding: 28px; line-height: 1.8; }
        h2 { margin-top: 0; color: #60a5fa; }
        h3 { color: #fbbf24; margin-bottom: 4px; }
    </style>
</head>
<body>
<div class="kotak">
    <h2>Latihan 1 - Nilai Akhir</h2>
<?php
// 1. Variabel nilai tugas, UTS, dan UAS
$nilaiTugas = 80;
$nilaiUTS   = 75;
$nilaiUAS   = 70;

// 2. Hitung nilai akhir
$nilaiAkhir = ($nilaiTugas + $nilaiUTS + $nilaiUAS) / 3;

// 5. Tampilkan hasil perhitungan
echo "<h3>Hasil Perhitungan</h3>";
echo "Nilai Tugas: " . $nilaiTugas . "<br>";
echo "Nilai UTS: " . $nilaiUTS . "<br>";
echo "Nilai UAS: " . $nilaiUAS . "<br>";
echo "Nilai Akhir: " . round($nilaiAkhir, 2) . "<br>";

// 3. Operator perbandingan: nilai akhir >= 60 ?
echo "<h3>Pemeriksaan</h3>";
echo "Nilai akhir >= 60: ";
var_export($nilaiAkhir >= 60);
echo "<br>";

// 4. Operator logika: tugas dan UTS masing-masing minimal 60 ?
echo "Tugas dan UTS masing-masing minimal 60: ";
var_export($nilaiTugas >= 60 && $nilaiUTS >= 60);
?>
</div>
</body>
</html>
