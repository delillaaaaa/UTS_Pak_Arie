<?php require 'koneksi.php'; ?>

<?php
$totalPeserta = $pdo->query("SELECT COUNT(*) FROM peserta")->fetchColumn();
$totalWorkshop = $pdo->query("SELECT COUNT(*) FROM workshop")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body { font-family: 'Segoe UI'; margin:0; display:flex; background:#f4f6f9; }
nav { width:220px; background:#2c3e50; color:white; padding:20px; }
nav a { display:block; padding:10px; color:#ccc; text-decoration:none; }
nav a:hover, .active { background:#3498db; color:white; border-radius:5px; }

.content { flex:1; padding:30px; }

.card { background:white; padding:20px; border-radius:8px; margin-bottom:20px; }

.flex { display:flex; gap:20px; }

table { width:100%; border-collapse:collapse; background:white; }
th { background:#3498db; color:white; }
th, td { padding:10px; border:1px solid #ddd; }
</style>
</head>

<body>

<nav>
<h3>Workshop App</h3>
<a href="index.php" class="active">Dashboard</a>
<a href="panitia.php">Panitia</a>
<a href="workshop.php">Workshop</a>
<a href="peserta.php">Peserta</a>
<a href="pendaftaran.php">Pendaftaran</a>
</nav>

<div class="content">

<div class="flex">
<div class="card">
<h3>Total Peserta</h3>
<h2><?= $totalPeserta ?></h2>
</div>

<div class="card">
<h3>Total Workshop</h3>
<h2><?= $totalWorkshop ?></h2>
</div>
</div>

<div class="card">
<h2>Data Pendaftaran</h2>

<table>
<tr>
<th>Peserta</th>
<th>Workshop</th>
<th>Tanggal</th>
<th>Tempat</th>
</tr>

<?php
$sql = "SELECT p.nama_peserta, w.judul_workshop, w.tanggal_workshop, w.tempat_workshop
FROM peserta_workshop pw
JOIN peserta p ON pw.id_peserta = p.id_peserta
JOIN workshop w ON pw.id_workshop = w.id_workshop";

foreach($pdo->query($sql) as $r){
echo "<tr>
<td>{$r['nama_peserta']}</td>
<td>{$r['judul_workshop']}</td>
<td>{$r['tanggal_workshop']}</td>
<td>{$r['tempat_workshop']}</td>
</tr>";
}
?>

</table>
</div>

</div>
</body>
</html>