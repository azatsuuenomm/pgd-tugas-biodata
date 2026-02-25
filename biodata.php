<?php
/* =========================
   (2) VARIABEL PHP
========================= */
$nama_lengkap   = "Gendhis Rose Pandanwangi";
$nama_panggilan = "Gendhis";
$agama          = "Islam";
$tempat_lahir   = "Kendal";
$tgl_lahir      = 30;
$bln_lahir      = "Juni";
$thn_lahir      = 2010;
$alamat         = "Perumahan Puri Campurejo Asri Blok.A21 Campurejo,Kecamatan Boja,Kabupaten Kendal";
$hobi           = ["Gaming","Cosplay","Menggambar"];
$skills         = 40;
$gender         = "Perempuan";
$kewarganegaraan= "Indonesia";
$no_wa          = "085133768200";
$email          = "gendhisrose@gmail.com";
$makanan        = ["Sate Kambing","Mie Ayam","Nasi Goreng"];
$minuman        = ["Es Teh","Kopi","Susu"];
$motto          = "hidup adalah kanvas untuk berkarya, ekspresi diri, dan proses kreatif yang tiada henti";

$pendidikan = [
  ["SD","SD HJ Isriati Baiturrahman 2",2016,2022],
  ["SMP","SMPN 1 Boja",2022,2025],
  ["SMK","SMKN 8 Semarang",2025,2028]
];

$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $thn_lahir;
$tahun_10 = $tahun_sekarang + 10;
$umur_10  = $umur + 10;
?>

<!DOCTYPE html>
<html>
<head>
<title>Biodata</title>

<!-- (1) HTML + CSS + JS -->
<style>
body{font-family:Arial;background:#f2f2f2}
.box{width:80%;margin:auto;background:#fff;padding:20px}
table{border-collapse:collapse;width:100%}
th,td{border:1px solid black;padding:8px;text-align:center}
</style>

</head>
<body>

<div class="box">

<!-- (11) ICON -->
<h2>👤 BIODATA SISWA</h2>

<!-- (10) FOTO -->
<img src="Foto.jpg" width="150">

<p>Nama Lengkap : <?= $nama_lengkap ?></p>
<p>Nama Panggilan : <?= $nama_panggilan ?></p>
<p>Agama : <?= $agama ?></p>
<p>TTL : <?= "$tempat_lahir, $tgl_lahir $bln_lahir $thn_lahir" ?></p>
<p>Umur : <?= $umur ?> tahun</p>
<p>Gender : <?= $gender ?></p>
<p>Alamat : <?= $alamat ?></p>
<p>Kewarganegaraan : <?= $kewarganegaraan ?></p>
<p>No WA : <?= $no_wa ?></p>
<p>Email : <?= $email ?></p>

<hr>

<!-- (4) KEINGINAN 10 TAHUN LAGI -->
<h3>Keinginan 10 Tahun Lagi</h3>
<p>
Hai namaku <?= $nama_panggilan ?>, saat ini tahun <?= $tahun_sekarang ?>,
aku berumur <?= $umur ?> tahun.
10 tahun lagi di tahun <?= $tahun_10 ?>,
di umur <?= $umur_10 ?> aku ingin menjadi mangaka.
</p>

<hr>

<!-- (5) RANGE SKILLS -->
<h3>Skills</h3>
<input type="range" min="0" max="100" value="<?= $skills ?>">

<hr>

<!-- (6) HOBI LIST 123 -->
<h3>Hobi</h3>
<ol>
<?php foreach($hobi as $h){ ?>
<li><?= $h ?></li>
<?php } ?>
</ol>

<!-- (7) MAKANAN LIST PERSEGI -->
<h3>Makanan Favorit</h3>
<ul type="square">
<?php foreach($makanan as $m){ ?>
<li><?= $m ?></li>
<?php } ?>
</ul>

<!-- (8) MINUMAN LIST ABC -->
<h3>Minuman Favorit</h3>
<ol type="A">
<?php foreach($minuman as $d){ ?>
<li><?= $d ?></li>
<?php } ?>
</ol>

<hr>

<!-- (9) RIWAYAT PENDIDIKAN -->
<h3>Riwayat Pendidikan</h3>
<table>
<tr>
<th>Tingkat</th><th>Sekolah</th><th>Mulai</th><th>Lulus</th>
</tr>
<?php foreach($pendidikan as $p){ ?>
<tr>
<td><?= $p[0] ?></td>
<td><?= $p[1] ?></td>
<td><?= $p[2] ?></td>
<td><?= $p[3] ?></td>
</tr>
<?php } ?>
</table>

<hr>

<!-- (12) MOTTO BERGERAK -->
<marquee><?= $motto ?></marquee>

<br><br>

<!-- (15) LINK KE HALAMAN JADWAL -->
<a href="jadwal.php">➡️ Lihat Jadwal</a>

</div>
</body>
</html>