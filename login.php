<?php
session_start();
require_once 'includes/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
if (!$username || !$password) $errors[] = 'Both fields required.';
if (empty($errors)) {
$stmt = $mysqli->prepare('SELECT id, password FROM users WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->bind_result($id, $hash);
if ($stmt->fetch() && password_verify($password, $hash)) {
$_SESSION['user_id'] = $id;
$_SESSION['username'] = $username;
header('Location: chat.php');
exit;
} else {
$errors[] = 'Invalid credentials.';
}
}
}
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — DevSite</title>
<link rel="stylesheet" href="styles.css">
</head>
<body class="centered-page">
<div class="card">
<h2>Login</h2>
<?php if ($errors): ?>
<div class="errors"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
<?php endif; ?>
<form method="post" action="login.php">
<label>Username <input name="username" required></label>
<label>Password <input name="password" type="password" required></label>
<button type="submit">Login</button>
</form>
<p>No account? <a href="register.php">Register</a></p>
</div>
</body>
</html>
