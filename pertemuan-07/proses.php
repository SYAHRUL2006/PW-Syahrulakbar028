<!DOCTYPE html>
<html>
<head>
    <title>Memeriksa Data Form</title>
</head>
<body>
    <h2>Form Data Mahasiswa</h2>
    <form method="post">
        <label>Nama Mahasiswa:</label>
        <input type="text" name="nama">
        <br>
        <label>NIM:</label>
        <input type="text" name="nim">
        <br>
        <button type="submit" name="kirim">Kirim</button>
    </form>
    <?php
    if (isset($_POST['kirim'])) {
        $nama = $_POST['nama'] ?? '';
        $nim  = $_POST['nim'] ?? '';
        if (empty($nama) || empty($nim)) {
            echo "<p>Nama atau NIM harus diisi!</p>";
        } else {
            echo "<h3>Data Berhasil Diterima</h3>";
            echo "Nama: " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . "<br>";
            echo "NIM: " . htmlspecialchars($nim, ENT_QUOTES, 'UTF-8');
        }
    }
    ?>
</body>
</html>
