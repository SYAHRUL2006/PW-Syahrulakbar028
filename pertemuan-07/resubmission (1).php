<?php
session_start();

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'] ?? '';
    $_SESSION['pesan'] = "Data berhasil disimpan!";
    $_SESSION['nama'] = $nama;
    header("Location: prg.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contoh PRG</title>
</head>
<body>
    <h2>Form Data Mahasiswa</h2>
    <form method="post" action="">
        <label>Nama Mahasiswa:</label>
        <input type="text" name="nama" required>
        <br><br>
        <button type="submit" name="simpan">
            Simpan
        </button>
    </form>
    <?php
    if (isset($_SESSION['pesan'])) {
        echo "<h3>" . htmlspecialchars($_SESSION['pesan'], ENT_QUOTES, 'UTF-8') .
            "</h3>";
        echo "Nama: " . htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8');
        unset($_SESSION['pesan']);
        unset($_SESSION['nama']);
    }
    ?>
</body>
</html>
