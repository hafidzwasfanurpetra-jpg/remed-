<?php
session_start();
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM pelanggaran WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pelanggaran Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fb; color: #1f2937; margin: 0; padding: 24px; }
        .container { max-width: 700px; margin: auto; background: #fff; border-radius: 14px; box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08); overflow: hidden; }
        .header { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; padding: 24px; }
        .content { padding: 24px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; }
        label { display: block; font-size: 13px; color: #374151; margin-bottom: 6px; font-weight: bold; }
        input { width: 100%; box-sizing: border-box; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-bottom: 12px; }
        button, .btn-link { border: none; border-radius: 8px; padding: 10px 12px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Data Pelanggaran</h1>
            <p>Perbarui data siswa yang melanggar aturan.</p>
        </div>
        <div class="content">
            <div class="card">
                <form action="process.php" method="post">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

                    <label for="nis">NIS</label>
                    <input id="nis" name="nis" value="<?= htmlspecialchars($row['nis']) ?>" required>

                    <label for="nama_siswa">Nama Siswa</label>
                    <input id="nama_siswa" name="nama_siswa" value="<?= htmlspecialchars($row['nama_siswa']) ?>" required>

                    <label for="jenis_pelanggaran">Jenis Pelanggaran</label>
                    <input id="jenis_pelanggaran" name="jenis_pelanggaran" value="<?= htmlspecialchars($row['jenis_pelanggaran']) ?>" required>

                    <label for="poin">Poin</label>
                    <input id="poin" type="number" name="poin" min="0" value="<?= (int)$row['poin'] ?>" required>

                    <button class="btn-primary" type="submit">Perbarui</button>
                    <a class="btn-link btn-secondary" href="index.php">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
