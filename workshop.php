<?php
require 'koneksi.php';

if (isset($_POST['save'])) {
    if ($_POST['id'] == "") {
        $stmt = $pdo->prepare("INSERT INTO workshop (judul_workshop, tanggal_workshop, tempat_workshop) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['judul'], $_POST['tanggal'], $_POST['tempat']]);
    } else {
        $stmt = $pdo->prepare("UPDATE workshop SET judul_workshop=?, tanggal_workshop=?, tempat_workshop=? WHERE id_workshop=?");
        $stmt->execute([$_POST['judul'], $_POST['tanggal'], $_POST['tempat'], $_POST['id']]);
    }
    header("Location: workshop.php");
    exit;
}

if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM workshop WHERE id_workshop=?")->execute([$_GET['del']]);
    header("Location: workshop.php");
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM workshop WHERE id_workshop = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Master Workshop</title>
    <style>
body{font-family:'Segoe UI';background:#f4f6f9;padding:30px;}
input,button{padding:10px;margin:5px;border-radius:5px;}
table{width:100%;background:white;border-collapse:collapse;}
th{background:#3498db;color:white;}
th,td{padding:10px;border:1px solid #ddd;}
</style></head>
<body style="font-family: sans-serif; display: flex;">
    <div style="padding: 30px; flex: 1;">
        <h2>Kelola Workshop</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit['id_workshop'] ?? '' ?>">
            <input type="text" name="judul" placeholder="Judul Workshop" value="<?= $edit['judul_workshop'] ?? '' ?>" required>
            <input type="date" name="tanggal" value="<?= $edit['tanggal_workshop'] ?? '' ?>" required>
            <input type="text" name="tempat" placeholder="Tempat" value="<?= $edit['tempat_workshop'] ?? '' ?>" required>
            <button type="submit" name="save">Simpan</button>
        </form>

        <table border="1" width="100%" style="border-collapse: collapse;">
            <tr><th>ID</th><th>Judul</th><th>Tanggal</th><th>Tempat</th><th>Aksi</th></tr>
            <?php foreach($pdo->query("SELECT * FROM workshop") as $r): ?>
            <tr>
                <td><?= $r['id_workshop'] ?></td>
                <td><?= $r['judul_workshop'] ?></td>
                <td><?= $r['tanggal_workshop'] ?></td>
                <td><?= $r['tempat_workshop'] ?></td>
                <td>
                    <a href="?edit=<?= $r['id_workshop'] ?>">Edit</a> | 
                    <a href="?del=<?= $r['id_workshop'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>