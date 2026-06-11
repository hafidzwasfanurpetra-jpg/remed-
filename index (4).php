<?php
session_start();
require 'db.php';

$stmt = $pdo->query('SELECT * FROM pelanggaran ORDER BY id DESC');
$pelanggaran = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pencatatan Pelanggaran Siswa (BK)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fb; color: #1f2937; margin: 0; padding: 24px; }
        .container { max-width: 1100px; margin: auto; background: #fff; border-radius: 14px; box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08); overflow: hidden; }
        .header { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; padding: 24px; }
        .content { padding: 24px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; }
        h2, h3 { margin-top: 0; }
        label { display: block; font-size: 13px; color: #374151; margin-bottom: 6px; font-weight: bold; }
        input, select { width: 100%; box-sizing: border-box; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-bottom: 12px; }
        button, .btn-link { border: none; border-radius: 8px; padding: 10px 12px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
        .btn-danger { background: #dc2626; color: #fff; }
        .alert { padding: 10px 12px; border-radius: 8px; background: #ecfdf5; color: #047857; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
        th { background: #eff6ff; color: #1e3a8a; }
        .actions { display: flex; gap: 8px; }
        @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pencatatan Pelanggaran Siswa (BK)</h1>
            <p>Kelola data siswa yang melanggar aturan dengan CRUD sederhana.</p>
        </div>
        <div class="content">
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert"><?= htmlspecialchars($_SESSION['flash']) ?></div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <div class="grid">
                <div class="card">
                    <h3>Tambah Pelanggaran</h3>
                    <form action="process.php" method="post">
                        <input type="hidden" name="action" value="store">
                        <label for="nis">NIS</label>
                        <input id="nis" name="nis" required>

                        <label for="nama_siswa">Nama Siswa</label>
                        <input id="nama_siswa" name="nama_siswa" required>

                        <label for="jenis_pelanggaran">Jenis Pelanggaran</label>
                        <input id="jenis_pelanggaran" name="jenis_pelanggaran" required>

                        <label for="poin">Poin</label>
                        <input id="poin" type="number" name="poin" min="0" value="0" required>

                        <button class="btn-primary" type="submit">Simpan</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Daftar Pelanggaran</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Poin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($pelanggaran): ?>
                                <?php foreach ($pelanggaran as $row): ?>
                                    <tr>
                                        <td><?= (int)$row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nis']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                                        <td><?= htmlspecialchars($row['jenis_pelanggaran']) ?></td>
                                        <td><?= (int)$row['poin'] ?></td>
                                        <td>
                                            <div class="actions">
                                                <a class="btn-link btn-secondary" href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
                                                <form action="process.php" method="post" onsubmit="return confirm('Hapus data ini?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                    <button class="btn-danger" type="submit">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">Belum ada data pelanggaran.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
