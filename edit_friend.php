<?php
require_once 'db.php';
require_auth();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: dashboard.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM online_friends WHERE id = ?');
$stmt->execute([$id]);
$friend = $stmt->fetch();
if (!$friend) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $gender = $_POST['gender'] ?? 'Other';
    $age = (int)($_POST['age'] ?? 0);
    $number = $_POST['number'] ?? '';
    $address = $_POST['address'] ?? '';
    $email = $_POST['email'] ?? '';

    $pdo->beginTransaction();
    $pdo->prepare('UPDATE online_friends SET name = ?, gender = ?, age = ? WHERE id = ?')->execute([$name, $gender, $age, $id]);

    $md5 = md5($number);
    $sha = hash('sha256', $address);
    $bcrypt = password_hash($email, PASSWORD_BCRYPT);

    // Check and update/insert MD5
    $stmt = $pdo->prepare('SELECT id FROM md5 WHERE friend_id = ?');
    $stmt->execute([$id]);
    if ($stmt->fetch()) {
      $pdo->prepare('UPDATE md5 SET number_md5 = ? WHERE friend_id = ?')->execute([$md5, $id]);
    } else {
      $pdo->prepare('INSERT INTO md5 (friend_id, number_md5) VALUES (?, ?)')->execute([$id, $md5]);
    }

    // Check and update/insert SHA256
    $stmt = $pdo->prepare('SELECT id FROM sha256 WHERE friend_id = ?');
    $stmt->execute([$id]);
    if ($stmt->fetch()) {
      $pdo->prepare('UPDATE sha256 SET address_sha256 = ? WHERE friend_id = ?')->execute([$sha, $id]);
    } else {
      $pdo->prepare('INSERT INTO sha256 (friend_id, address_sha256) VALUES (?, ?)')->execute([$id, $sha]);
    }

    // Check and update/insert BCRYPT
    $stmt = $pdo->prepare('SELECT id FROM bcrypt WHERE friend_id = ?');
    $stmt->execute([$id]);
    if ($stmt->fetch()) {
      $pdo->prepare('UPDATE bcrypt SET email_bcrypt = ? WHERE friend_id = ?')->execute([$bcrypt, $id]);
    } else {
      $pdo->prepare('INSERT INTO bcrypt (friend_id, email_bcrypt) VALUES (?, ?)')->execute([$id, $bcrypt]);
    }

    $pdo->commit();
    header('Location: dashboard.php');
    exit;
}

// Load existing hashed values for display
$md5_stmt = $pdo->prepare('SELECT number_md5 FROM md5 WHERE friend_id = ?');
$md5_stmt->execute([$id]);
$md5row = $md5_stmt->fetch();

$sha_stmt = $pdo->prepare('SELECT address_sha256 FROM sha256 WHERE friend_id = ?');
$sha_stmt->execute([$id]);
$sharow = $sha_stmt->fetch();

$bcrypt_stmt = $pdo->prepare('SELECT email_bcrypt FROM bcrypt WHERE friend_id = ?');
$bcrypt_stmt->execute([$id]);
$bcr = $bcrypt_stmt->fetch();

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Friend</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
<h2>Edit Friend #<?= $friend['id'] ?></h2>
<?php if ($error): ?><p class="error"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post">
  <fieldset><legend>Plain text</legend>
    <label>Name: <input name="name" type="text" value="<?=htmlspecialchars($friend['name'])?>"></label>
    <label>Gender: <select name="gender"><option <?=($friend['gender']=='Male')?'selected':''?>>Male</option><option <?=($friend['gender']=='Female')?'selected':''?>>Female</option><option <?=($friend['gender']=='Other')?'selected':''?>>Other</option></select></label>
    <label>Age: <input name="age" type="number" value="<?=htmlspecialchars($friend['age'])?>"></label>
  </fieldset>
  <fieldset><legend>To be hashed (enter new values to update hashes)</legend>
    <label>Number (MD5): <input name="number" type="text"></label>
    <div class="small">Current MD5: <?=htmlspecialchars($md5row['number_md5'] ?? '')?></div>
    <label>Address (SHA256): <input name="address" type="text"></label>
    <div class="small">Current SHA256: <?=htmlspecialchars($sharow['address_sha256'] ?? '')?></div>
    <label>Email (Bcrypt): <input name="email" type="text"></label>
    <div class="small">Current bcrypt: <?=htmlspecialchars($bcr['email_bcrypt'] ?? '')?></div>
  </fieldset>
  <button type="submit">Save</button>
</form>
<p class="small"><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
