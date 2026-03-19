<?php
require_once 'db.php';
ensure_session();

if (isset($_SESSION['admin'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Username and password required.';
    } else {
        // check exists
        $stmt = $pdo->prepare('SELECT id FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins = $pdo->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
            $ins->execute([$username, $hash]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Register</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="auth-container">
    <h2>Create Admin Account</h2>
    <?php if ($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post" class="auth-form">
        <label>
            Username
            <input name="username" type="text" placeholder="Choose a username" required autofocus>
        </label>
        <label>
            Password
            <input name="password" type="password" placeholder="Create a strong password" required>
        </label>
        <button type="submit">Register</button>
    </form>
    <div class="auth-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>
</body>
</html>
