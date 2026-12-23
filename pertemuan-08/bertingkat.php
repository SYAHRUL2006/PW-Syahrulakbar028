<?php
// PERCOBAAN: hanya menggunakan include (bukan include_once).
// Hasil yang diharapkan: Fatal error: Cannot redeclare tampildata()
// karena file fungsi.php dimasukkan dua kali sehingga fungsi dideklarasikan berulang.
include 'fungsi.php';
include 'fungsi.php';

tampildata();
?>
