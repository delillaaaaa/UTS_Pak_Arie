<?php
require 'koneksi.php';

if(isset($_POST['save'])){
    if($_POST['id']==""){
        $stmt=$pdo->prepare("INSERT INTO panitia (nama_panitia,kontak_panitia,email_panitia,jabatan) VALUES (?,?,?,?)");
        $stmt->execute([$_POST['nama'],$_POST['kontak'],$_POST['email'],$_POST['jabatan']]);
    } else {
        $stmt=$pdo->prepare("UPDATE panitia SET nama_panitia=?,kontak_panitia=?,email_panitia=?,jabatan=? WHERE id_panitia=?");
        $stmt->execute([$_POST['nama'],$_POST['kontak'],$_POST['email'],$_POST['jabatan'],$_POST['id']]);
    }
    header("Location: panitia.php"); exit;
}

if(isset($_GET['del'])){
    $pdo->prepare("DELETE FROM panitia WHERE id_panitia=?")->execute([$_GET['del']]);
    header("Location: panitia.php"); exit;
}

$edit=null;
if(isset($_GET['edit'])){
    $stmt=$pdo->prepare("SELECT * FROM panitia WHERE id_panitia=?");
    $stmt->execute([$_GET['edit']]);
    $edit=$stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body{font-family:'Segoe UI';background:#f4f6f9;padding:30px;}
input,button{padding:10px;margin:5px;border-radius:5px;}
table{width:100%;background:white;border-collapse:collapse;}
th{background:#3498db;color:white;}
th,td{padding:10px;border:1px solid #ddd;}
</style>
</head>

<body>

<a href="index.php">⬅ Dashboard</a>

<h2>Data Panitia</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id_panitia'] ?? '' ?>">
<input name="nama" placeholder="Nama" value="<?= $edit['nama_panitia'] ?? '' ?>">
<input name="kontak" placeholder="Kontak" value="<?= $edit['kontak_panitia'] ?? '' ?>">
<input name="email" placeholder="Email" value="<?= $edit['email_panitia'] ?? '' ?>">
<input name="jabatan" placeholder="Jabatan" value="<?= $edit['jabatan'] ?? '' ?>">
<button name="save">Simpan</button>
</form>

<table>
<tr><th>ID</th><th>Nama</th><th>Jabatan</th><th>Aksi</th></tr>

<?php foreach($pdo->query("SELECT * FROM panitia") as $r): ?>
<tr>
<td><?= $r['id_panitia'] ?></td>
<td><?= $r['nama_panitia'] ?></td>
<td><?= $r['jabatan'] ?></td>
<td>
<a href="?edit=<?= $r['id_panitia'] ?>">Edit</a> |
<a href="?del=<?= $r['id_panitia'] ?>">Hapus</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>