<?php
// ===================
// DATA JADWAL
// ===================

$jadwal = [
    "Senin"  => ["MTK", "Sejarah", "Pendidikan Agama", "Bahasa Inggris", "Bahasa Indonesia"],
    "Selasa" => ["IPAS", "PPS", "Bahasa Jawa", "Seni Budaya", "-"],
    "Rabu"   => ["PGD Bu Imanita", "PGD Pak Agung", "GIM ", "-", "-"],
    "Kamis"  => ["Penjas", "Sejarah", "Bahasa Inggris", "MTK", "Bahasa Indonesia"],
    "Jumat"  => ["Informatika", "KKA", "IPAS", "PGD Pak Agung", "-"]
];


$nama_kamu = "Gendhis";

$piket = [
    "Senin"  => ["Cindy","Nata","Tsabita","Naila","Kartika","Rasya", "Yusuf", "Habibi"],
    "Selasa" => ["Keisha","Shafanira","Aurora","Sila","Syauqi","Nail", "Wahyu", "-"],
    "Rabu"   => ["Anin","Shifa","Tania","Fasya","Eka","Dzaky", "Vino", "-"],
    "Kamis"  => ["Aida","Maharani","Alya","Denia","Ravid","Ibnu", "Tegar", "-"],
    "Jumat"  => ["Aqila","Alais","Gendhis","Cloudya","Aziz","Raka", "Rahyan", "-"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Sekolah</title>

<style>
body{
    font-family: Arial;
}
table{
    border-collapse: collapse;
    width: 100%;
    margin-bottom: 20px;
}
th, td{
    border: 1px solid black;
    padding: 8px;
    text-align: center;
}
th{
    background: #ddd;
}
.highlight{
    background: yellow;
    font-weight: bold;
}
</style>

</head>
<body>

<h2>📚 Jadwal Pelajaran</h2>

<table>
<tr>
    <th>Hari</th>
    <th>Jam 1</th>
    <th>Jam 2</th>
    <th>Jam 3</th>
    <th>Jam 4</th>
    <th>Jam 5</th>
</tr>

<?php foreach($jadwal as $hari => $mapel) { ?>
<tr>
    <td><?php echo $hari; ?></td>
    <?php foreach($mapel as $m) { ?>
        <td><?php echo $m; ?></td>
    <?php } ?>
</tr>
<?php } ?>

</table>

<hr>

<h2>🧹 Jadwal Piket</h2>

<table border="1">
<tr>
    <th>Hari</th>
    <th>1</th>
    <th>2</th>
    <th>3</th>
    <th>4</th>
    <th>5</th>
    <th>6</th>
    <th>7</th>
    <th>8</th>
</tr>

<?php
foreach($piket as $hari => $anggota){
    echo "<tr>";
    echo "<td>$hari</td>";

    foreach($anggota as $nama){
        if($nama == $nama_kamu){
            echo "<td style='background:yellow; font-weight:bold;'>$nama</td>";
        } else {
            echo "<td>$nama</td>";
        }
    }

    echo "</tr>";
}
?>

</table>

<a href="biodata.php">⬅ Kembali ke Biodata</a>

</body>
</html>