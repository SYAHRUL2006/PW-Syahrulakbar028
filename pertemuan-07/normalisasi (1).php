<!DOCTYPE html>
<html>
<head>
    <title>Contoh GET PHP</title>
</head>
<body>
    <h2>Pencarian Mahasiswa</h2>
    <form action="" method="get">
        <label>Nama Mahasiswa:</label>
        <input type="text" name="nama_mhs">
        <button type="submit">Cari</button>
    </form>
    <?php
    if (isset($_GET['nama_mhs'])) {
        $nama = $_GET['nama_mhs'];

        echo "<p>Nama yang dicari: "
            . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8')
            . "</p>";
    }
    ?>
</body>
</html>
