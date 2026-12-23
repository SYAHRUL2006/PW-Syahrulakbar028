<?php
$sql = "SELECT * FROM t_mahasiswa";
$result = $conn->query($sql);
?>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Jenis Kelamin</th>
        <th>Alamat</th>
    </tr>
    <?php
    $no = 1;
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
    ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nim']); ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['prodi']); ?></td>
                <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
            </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='6'>Data belum tersedia</td></tr>";
    }
    ?>
</table>
