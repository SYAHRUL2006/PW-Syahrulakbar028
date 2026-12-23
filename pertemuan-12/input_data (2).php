<h2>Form Input Mahasiswa</h2>
<form method="POST" action="simpan_mhs.php">
    NIM <br>
    <input type="text" name="nim">
    <br>
    Nama <br>
    <input type="text" name="nama">
    <br>
    Program Studi <br>
    <select name="prodi">
        <option value="">-- Pilih Prodi --</option>
        <option value="Sistem Informasi">Sistem Informasi</option>
        <option value="Teknik Informatika">Teknik Informatika</option>
        <option value="Bisnis Digital">Bisnis Digital</option>
    </select>
    <br>
    Jenis Kelamin <br>
    <input type="radio" name="jenis_kelamin" value="L"> Laki-laki
    <input type="radio" name="jenis_kelamin" value="P"> Perempuan
    <br>
    Alamat <br>
    <textarea name="alamat"></textarea>
    <br>
    <button type="submit" name="simpan">Simpan</button>
</form>
