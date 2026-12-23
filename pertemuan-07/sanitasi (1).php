<!DOCTYPE html>
<html>
<head>
    <title>Proses GET</title>
</head>
<body>
    <h2>Data Diterima</h2>
    <?php
    if (isset($_GET['nimmhs']) && isset($_GET['namamhs'])) {
        $nim  = $_GET['nimmhs'];
        $nama = $_GET['namamhs'];

        echo "NIM: " . htmlspecialchars($nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
    }
    ?>
</body>
</html>
