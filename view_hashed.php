<?php
require_once 'db.php';
require_auth();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: dashboard.php'); exit; }

$md5_stmt = $pdo->prepare('SELECT number_md5 FROM md5 WHERE friend_id = ?');
$md5_stmt->execute([$id]);
$md5_row = $md5_stmt->fetch();

$sha_stmt = $pdo->prepare('SELECT address_sha256 FROM sha256 WHERE friend_id = ?');
$sha_stmt->execute([$id]);
$sha_row = $sha_stmt->fetch();

$bcrypt_stmt = $pdo->prepare('SELECT email_bcrypt FROM bcrypt WHERE friend_id = ?');
$bcrypt_stmt->execute([$id]);
$bcrypt_row = $bcrypt_stmt->fetch();

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Hashed Data</title>
  <link rel="stylesheet" href="assets/styles.css">
  <style>
    .hash-table { margin-top: 20px; }
    .hash-table td { word-break: break-all; font-family: 'Courier New', monospace; font-size: 12px; }
  </style>
</head>
<body>
<div class="container">
<h2>Hashed Data for Friend #<?= $id ?></h2>
<table class="data hash-table">
  <tr><th>MD5 (number)</th><td><?=htmlspecialchars($md5_row['number_md5'] ?? '')?></td></tr>
  <tr><th>SHA256 (address)</th><td><?=htmlspecialchars($sha_row['address_sha256'] ?? '')?></td></tr>
  <tr><th>Bcrypt (email)</th><td><?=htmlspecialchars($bcrypt_row['email_bcrypt'] ?? '')?></td></tr>
</table>
<p class="small"><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
