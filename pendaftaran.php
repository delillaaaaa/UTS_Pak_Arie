<?php require 'koneksi.php'; ?>
<?php
if(isset($_POST['save'])){
    if($_POST['id_peserta'] && $_POST['id_workshop']){
        $stmt = $pdo->prepare("INSERT INTO peserta_workshop (id_peserta, id_workshop) VALUES (?, ?)");
        $stmt->execute([$_POST['id_peserta'], $_POST['id_workshop']]);
    }
    header("Location: pendaftaran.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Workshop</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f6f9; }
        .container { padding: 30px; }
        select, button {
            padding: 10px;
            margin: 5px;
            border-radius: 5px;
        }
        button {
            background: #3498db;
            color: white;
            border: none;
        }
        button:hover { background: #2980b9; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }
        .container{padding:30px;}
        th { background: #3498db; color: white; }
        th, td { padding: 10px; border: 1px solid #ddd; }
    </style>
</head>

<body>
    <a href="index.php">⬅ Dashboard</a>
<div class="container">

<h2>Pendaftaran Workshop</h2>

<form method="POST">
    <select name="id_peserta" required>
        <option value="">-- Pilih Peserta --</option>
        <?php foreach($pdo->query("SELECT * FROM peserta") as $p): ?>
        <option value="<?= $p['id_peserta'] ?>"><?= $p['nama_peserta'] ?></option>
        <?php endforeach; ?>
    </select>

    <select name="id_workshop" required>
        <option value="">-- Pilih Workshop --</option>
        <?php foreach($pdo->query("SELECT * FROM workshop") as $w): ?>
        <option value="<?= $w['id_workshop'] ?>"><?= $w['judul_workshop'] ?></option>
        <?php endforeach; ?>
    </select>

    <button name="save">Daftar</button>
</form>

<table>
<tr><th>Peserta</th><th>Workshop</th></tr>

<?php
$sql = "SELECT p.nama_peserta, w.judul_workshop 
        FROM peserta_workshop pw
        JOIN peserta p ON pw.id_peserta = p.id_peserta
        JOIN workshop w ON pw.id_workshop = w.id_workshop";

foreach($pdo->query($sql) as $r):
?>
<tr>
<td><?= $r['nama_peserta'] ?></td>
<td><?= $r['judul_workshop'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>
</body>
</html>