<?php
require_once 'db.php';
require_auth();

$stmt = $pdo->query('SELECT * FROM online_friends ORDER BY id ASC');
$friends = $stmt->fetchAll();

// Get hashed data from separate tables
$md5_map = [];
$sha256_map = [];
$bcrypt_map = [];

$md5_query = $pdo->query('SELECT friend_id, number_md5 FROM md5');
foreach ($md5_query->fetchAll() as $m) {
  $md5_map[$m['friend_id']] = $m;
}

$sha256_query = $pdo->query('SELECT friend_id, address_sha256 FROM sha256');
foreach ($sha256_query->fetchAll() as $s) {
  $sha256_map[$s['friend_id']] = $s;
}

$bcrypt_query = $pdo->query('SELECT friend_id, email_bcrypt FROM bcrypt');
foreach ($bcrypt_query->fetchAll() as $b) {
  $bcrypt_map[$b['friend_id']] = $b;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/styles.css">
  <style>
    .view-toggle { margin: 20px 0; }
    .view-toggle button { padding: 10px 20px; margin-right: 10px; cursor: pointer; }
    .view-toggle button.active { font-weight: bold; background-color: #4CAF50; color: white; }
    .table-section { display: none; }
    .table-section.active { display: block; }
  </style>
  <script>
    function showTable(view) {
      document.querySelectorAll('.table-section').forEach(el => el.classList.remove('active'));
      document.getElementById(view).classList.add('active');
      document.querySelectorAll('.view-toggle button').forEach(btn => btn.classList.remove('active'));
      event.target.classList.add('active');
    }
  </script>
</head>
<body>
<div class="container">
<h2>Dashboard</h2>
<p class="nav">Welcome, <?=htmlspecialchars($_SESSION['admin'])?> | <a href="logout.php" class="btn secondary">Logout</a></p>
<p><a class="btn" href="add_friend.php">Add Friend</a></p>

<div class="view-toggle">
  <button class="active" onclick="showTable('plain-text')">View Plain Text</button>
  <button onclick="showTable('hashed-data')">Hashed Data</button>
</div>

<div id="plain-text" class="table-section active">
  <h3>Plain Text Data</h3>
  <table class="data">
    <tr><th>ID</th><th>Name</th><th>Gender</th><th>Age</th><th>Actions</th></tr>
    <?php foreach ($friends as $f): ?>
    <tr>
      <td><?= $f['id'] ?></td>
      <td><?= htmlspecialchars($f['name']) ?></td>
      <td><?= htmlspecialchars($f['gender']) ?></td>
      <td><?= htmlspecialchars($f['age']) ?></td>
      <td><a href="edit_friend.php?id=<?=$f['id']?>">Edit</a></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<div id="hashed-data" class="table-section">
  <h3>Hashed Data</h3>
  <table class="data">
    <tr><th>ID</th><th>MD5 (Phone #)</th><th>SHA-256 (Address)</th><th>BCRYPT (Email)</th><th>Actions</th></tr>
    <?php foreach ($friends as $f): ?>
    <tr>
      <td><?= $f['id'] ?></td>
      <td><?= htmlspecialchars($md5_map[$f['id']]['number_md5'] ?? '') ?></td>
      <td><?= htmlspecialchars($sha256_map[$f['id']]['address_sha256'] ?? '') ?></td>
      <td><?= htmlspecialchars($bcrypt_map[$f['id']]['email_bcrypt'] ?? '') ?></td>
      <td><a href="edit_friend.php?id=<?=$f['id']?>">Edit</a></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

</div>
</body>
</html>
