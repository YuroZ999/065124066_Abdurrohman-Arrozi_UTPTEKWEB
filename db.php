<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'audio_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHAR', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHAR,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:2rem;color:#721c24;background:#f8d7da;border-radius:8px;margin:2rem;">
        <strong>❌ Koneksi Database Gagal</strong><br><br>
        ' . htmlspecialchars($e->getMessage()) . '<br><br>
        <small>Pastikan Laragon aktif dan database <b>' . DB_NAME . '</b> sudah dibuat via HeidiSQL.</small>
    </div>');
}