<?php
require 'koneksi.php';

if (isset($_POST['save'])) {
    if ($_POST['id'] == "") {
        $stmt = $pdo->prepare("INSERT INTO peserta (nama_peserta, kontak_peserta, email_peserta) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nama'], $_POST['kontak'], $_POST['email']]);
    } else {
        $stmt = $pdo->prepare("UPDATE peserta SET nama_peserta=?, kontak_peserta=?, email_peserta=? WHERE id_peserta=?");
        $stmt->execute([$_POST['nama'], $_POST['kontak'], $_POST['email'], $_POST['id']]);
    }
    header("Location: peserta.php");
    exit;
}

if (isset($_GET['del'])) {
    $stmt = $pdo->prepare("DELETE FROM peserta WHERE id_peserta=?");
    $stmt->execute([$_GET['del']]);
    header("Location: peserta.php");
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM peserta WHERE id_peserta=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<style>
body{font-family:'Segoe UI';background:#f4f6f9;padding:30px;}
input,button{padding:10px;margin:5px;border-radius:5px;}
table{width:100%;background:white;border-collapse:collapse;}
th{background:#3498db;color:white;}
th,td{padding:10px;border:1px solid #ddd;} </style> 
<div class="container">

<a href="index.php">⬅ Dashboard</a>

<h2>Data Peserta</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $edit['id_peserta'] ?? '' ?>">
    <input type="text" name="nama" placeholder="Nama" value="<?= $edit['nama_peserta'] ?? '' ?>" required>
    <input type="text" name="kontak" placeholder="Kontak" value="<?= $edit['kontak_peserta'] ?? '' ?>" required>
    <input type="email" name="email" placeholder="Email" value="<?= $edit['email_peserta'] ?? '' ?>" required>
    <button type="submit" name="save">Simpan</button>
</form>

<br>

<form method="GET">
    <input type="text" name="cari" placeholder="Cari nama..." value="<?= $_GET['cari'] ?? '' ?>">
    <button>Cari</button>
</form>

<table border="1" width="100%" style="border-collapse:collapse; margin-top:10px;">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Aksi</th>
</tr>

<?php
$cari = $_GET['cari'] ?? '';

if($cari != ''){
    $stmt = $pdo->prepare("SELECT * FROM peserta WHERE nama_peserta LIKE ?");
    $stmt->execute(["%$cari%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM peserta");
}
$stmt->execute(["%$cari%"]);

foreach($stmt as $r):
?>

<tr>
    <td><?= $r['id_peserta'] ?></td>
    <td><?= $r['nama_peserta'] ?></td>
    <td><?= $r['email_peserta'] ?></td>
    <td>
        <a href="?edit=<?= $r['id_peserta'] ?>">Edit</a> |
        <a href="?del=<?= $r['id_peserta'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>

<?php endforeach; ?>

</table>
</div>
</body>