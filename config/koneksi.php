<?php
// Konfigurasi koneksi. Saat deployment, ganti nilai di bawah dengan data hosting.
// JANGAN kirim password asli hosting saat mengumpulkan ZIP.
$host = 'localhost';
$db   = 'relawan_sosial';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal.');
}

// Helper agar output aman dari XSS
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
