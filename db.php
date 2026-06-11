<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'remedhz_bk';

try {
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo = new PDO("mysql:host={$host};dbname={$database};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("CREATE TABLE IF NOT EXISTS `pelanggaran` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `nis` VARCHAR(30) NOT NULL,
        `nama_siswa` VARCHAR(100) NOT NULL,
        `jenis_pelanggaran` VARCHAR(100) NOT NULL,
        `poin` INT UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}
?>
