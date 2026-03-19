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
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="auth-container">
    <h2>Admin Login</h2>
    <?php if ($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post" class="auth-form">
        <label>
            Username
            <input name="username" type="text" placeholder="Enter your username" required autofocus>
        </label>
        <label>
            Password
            <input name="password" type="password" placeholder="Enter your password" required>
        </label>
        <button type="submit">Login</button>
    </form>
    <div class="auth-link">
        Don't have an account? <a href="register.php">Create one here</a>
    </div>
    <p> user: admin <br> password: 12345 </p>
</div>
</body>
</html>
