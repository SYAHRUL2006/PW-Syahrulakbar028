<?php
$menu = [
    "Array" => [
        ["array.php", "Array terindeks"],
        ["fungsiarray.php", "Fungsi pendukung array"],
        ["asosiatifarray.php", "Array asosiatif"],
        ["foreacharrayterindex.php", "foreach array terindeks"],
        ["foreacharratasosiatif.php", "foreach array asosiatif"],
        ["bertingkat.php", "foreach array bertingkat"],
        ["arraytabel.php", "Array dalam tabel HTML"]
    ],
    "Fungsi" => [
        ["fungsi.php", "Fungsi dasar"],
        ["fungsi_parameter.php", "Latihan: fungsi 3 parameter"],
        ["fungsi_return.php", "Latihan: fungsi return"],
        ["array_fungsi.php", "Mengolah array dengan fungsi"]
    ],
    "Modularisasi" => [
        ["pengolahan_data/index.php", "Pengolahan data (require)"],
        ["belajar_include/index.php", "include dan require"],
        ["include_once/index.php", "include_once"],
        ["include_once/index_include.php", "Percobaan include (error)"]
    ],
    "Debugging" => [
        ["contoh_error.php", "Program dengan kesalahan"],
        ["contoh_error_fix.php", "Setelah diperbaiki"]
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pertemuan 9 - Larik, Fungsi, dan Modularisasi</title>
<style>
  body{font-family:"Segoe UI",Arial,sans-serif;background:#0f172a;color:#e2e8f0;margin:0;padding:40px 20px}
  .wrap{max-width:760px;margin:auto}
  h1{margin:0 0 4px;color:#60a5fa}
  .sub{color:#94a3b8;margin-bottom:28px}
  h2{color:#fbbf24;font-size:16px;text-transform:uppercase;letter-spacing:.1em;margin:26px 0 10px}
  a{display:block;background:#1e293b;border:1px solid #334155;border-radius:10px;padding:12px 16px;
    margin-bottom:8px;color:#e2e8f0;text-decoration:none}
  a:hover{border-color:#60a5fa}
  small{color:#94a3b8;float:right}
</style>
</head>
<body>
<div class="wrap">
  <h1>Pemrograman Web</h1>
  <div class="sub">Larik, Fungsi, dan Modularisasi PHP Terstruktur</div>
  <?php foreach ($menu as $judul => $daftar) { ?>
    <h2><?php echo $judul; ?></h2>
    <?php foreach ($daftar as $item) { ?>
      <a href="<?php echo $item[0]; ?>"><?php echo $item[1]; ?><small><?php echo $item[0]; ?></small></a>
    <?php } ?>
  <?php } ?>
</div>
</body>
</html>
