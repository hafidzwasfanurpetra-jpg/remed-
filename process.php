<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'store') {
    $nis = trim($_POST['nis'] ?? '');
    $nama_siswa = trim($_POST['nama_siswa'] ?? '');
    $jenis_pelanggaran = trim($_POST['jenis_pelanggaran'] ?? '');
    $poin = (int)($_POST['poin'] ?? 0);

    if ($nis === '' || $nama_siswa === '' || $jenis_pelanggaran === '') {
        $_SESSION['flash'] = 'Semua field wajib diisi.';
        header('Location: index.php');
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO pelanggaran (nis, nama_siswa, jenis_pelanggaran, poin) VALUES (?, ?, ?, ?)');
    $stmt->execute([$nis, $nama_siswa, $jenis_pelanggaran, $poin]);

    $_SESSION['flash'] = 'Data pelanggaran berhasil ditambahkan.';
    header('Location: index.php');
    exit;
}

if ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $nis = trim($_POST['nis'] ?? '');
    $nama_siswa = trim($_POST['nama_siswa'] ?? '');
    $jenis_pelanggaran = trim($_POST['jenis_pelanggaran'] ?? '');
    $poin = (int)($_POST['poin'] ?? 0);

    if ($id <= 0 || $nis === '' || $nama_siswa === '' || $jenis_pelanggaran === '') {
        $_SESSION['flash'] = 'Data yang diedit tidak valid.';
        header('Location: index.php');
        exit;
    }

    $stmt = $pdo->prepare('UPDATE pelanggaran SET nis = ?, nama_siswa = ?, jenis_pelanggaran = ?, poin = ? WHERE id = ?');
    $stmt->execute([$nis, $nama_siswa, $jenis_pelanggaran, $poin, $id]);

    $_SESSION['flash'] = 'Data pelanggaran berhasil diperbarui.';
    header('Location: index.php');
    exit;
}

if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM pelanggaran WHERE id = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = 'Data pelanggaran berhasil dihapus.';
    }

    header('Location: index.php');
    exit;
}

header('Location: index.php');
exit;
