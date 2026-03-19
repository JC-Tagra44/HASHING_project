<?php
require_once 'db.php';
require_auth();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: dashboard.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM online_friends WHERE id = ?');
$stmt->execute([$id]);
$f = $stmt->fetch();
if (!$f) { header('Location: dashboard.php'); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Plain Friend</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
<h2>Plain text for friend #<?= $f['id'] ?></h2>
<table class="data">
  <tr><th>ID</th><td><?= $f['id'] ?></td></tr>
  <tr><th>Name</th><td><?= htmlspecialchars($f['name']) ?></td></tr>
  <tr><th>Gender</th><td><?= htmlspecialchars($f['gender']) ?></td></tr>
  <tr><th>Age</th><td><?= htmlspecialchars($f['age']) ?></td></tr>
</table>
<p class="small"><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
