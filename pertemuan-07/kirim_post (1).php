<!DOCTYPE html>
<html>
<head>
    <title>Validasi Data Mahasiswa</title>
</head>
<body>
    <h2>Form Pendaftaran Mahasiswa</h2>
    <form method="post">
        <label>Nama:</label>
        <input type="text" name="nama">
        <br><br>
        <label>NIM:</label>
        <input type="text" name="nim">
        <br><br>
        <label>Email:</label>
        <input type="text" name="email">
        <br><br>
        <button type="submit" name="kirim">
            Daftar
        </button>
    </form>
    <?php
    if (isset($_POST['kirim'])) {
        $nama  = trim($_POST['nama'] ?? '');
        $nim   = trim($_POST['nim'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pesan = [];

        if ($nama == '') {
            $pesan[] = "Nama tidak boleh kosong.";
        }
        if (!preg_match('/^[0-9]+$/', $nim)) {
            $pesan[] = "NIM harus berupa angka.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan[] = "Format email tidak valid.";
        }
        if (count($pesan) > 0) {
            echo "<h3>Validasi Gagal</h3>";
            foreach ($pesan as $item) {
                echo "<p>" .
                htmlspecialchars($item, ENT_QUOTES, 'UTF-8') .
                "</p>";
            }
        } else {
            echo "<h3>Pendaftaran Berhasil</h3>";
            echo "Nama: " .
                htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . "<br>";
            echo "NIM: " .
                htmlspecialchars($nim, ENT_QUOTES, 'UTF-8') . "<br>";
            echo "Email: " .
                htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        }
    }
    ?>
</body>
</html>
