<?php
$telepon = "0812-3456-7890";
echo "Sebelum dibersihkan : " . $telepon . "<br>";
$telepon = preg_replace('/[^0-9]/', '', $telepon);
echo "Sesudah dibersihkan : " . $telepon;
?>
