<?php
require __DIR__ . '/../config.php';
session_start();

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,   // prepared statement asli
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Periksa config.php');
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function flash($msg, $type = 'ok') { $_SESSION['flash'] = [$msg, $type]; }
function redirect($url) { header('Location: ' . $url); exit; }
// Ambil pesan dari SIGNAL trigger (SQLSTATE 45000) atau pesan umum
function pesan_db(PDOException $e, $umum = 'Operasi gagal.') {
    return ($e->getCode() === '45000') ? $e->errorInfo[2] : $umum;
}
