<?php
require_once 'db.php';
require_auth();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $gender = $_POST['gender'] ?? 'Other';
    $age = (int)($_POST['age'] ?? 0);
    $number = $_POST['number'] ?? '';
    $address = $_POST['address'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($name === '') $error = 'Name required.';
    if ($error === '') {
        $pdo->beginTransaction();
        $ins = $pdo->prepare('INSERT INTO online_friends (name, gender, age) VALUES (?, ?, ?)');
        $ins->execute([$name, $gender, $age]);
        $friend_id = $pdo->lastInsertId();

        $md5 = md5($number);
        $sha = hash('sha256', $address);
        $bcrypt = password_hash($email, PASSWORD_BCRYPT);

        $pdo->prepare('INSERT INTO md5 (friend_id, number_md5) VALUES (?, ?)')
          ->execute([$friend_id, $md5]);
        $pdo->prepare('INSERT INTO sha256 (friend_id, address_sha256) VALUES (?, ?)')
          ->execute([$friend_id, $sha]);
        $pdo->prepare('INSERT INTO bcrypt (friend_id, email_bcrypt) VALUES (?, ?)')
          ->execute([$friend_id, $bcrypt]);

        $pdo->commit();
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Friend</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
<h2>Add Friend</h2>
<?php if ($error): ?><p class="error"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post">
  <fieldset><legend>Plain text</legend>
    <label>Name: <input name="name" type="text"></label>
    <label>Gender: <select name="gender"><option>Male</option><option>Female</option><option selected>Other</option></select></label>
    <label>Age: <input name="age" type="number"></label>
  </fieldset>
  <fieldset><legend>To be hashed</legend>
    <label>Number (MD5): <input name="number" type="text"></label>
    <label>Address (SHA256): <input name="address" type="text"></label>
    <label>Email (Bcrypt): <input name="email" type="text"></label>
  </fieldset>
  <button type="submit">Add</button>
</form>
<p class="small"><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
