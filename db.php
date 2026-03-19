<?php
// Database connection using PDO
$db_host = '127.0.0.1';
$db_name = 'lab8';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function ensure_session() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function require_auth() {
    ensure_session();
    if (empty($_SESSION['admin'])) {
        header('Location: login.php');
        exit;
    }
}

?>
