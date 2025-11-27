<?php
session_start();
require_once 'includes/db.php';


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';


if (!$username || !$email || !$password) {
$errors[] = 'All fields are required.';
}


if (empty($errors)) {
// check duplicates
$stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
$stmt->bind_param('ss', $username, $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
$errors[] = 'Username or email already taken.';
} else {
$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $mysqli->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
$ins->bind_param('sss', $username, $email, $hash);
if ($ins->execute()) {
$_SESSION['user_id'] = $ins->insert_id;
$_SESSION['username'] = $username;
header('Location: index.html');
exit;
} else {
$errors[] = 'Registration failed.';
}
}
}
}
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register — DevSite</title>
<link rel="stylesheet" href="styles.css">
</head>
<body class="centered-page">
<div class="card">
<h2>Create account</h2>
<?php if ($errors): ?>
<div class="errors"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
<?php endif; ?>
<form method="post" action="register.php">
<label>Username <input name="username" required></label>
<label>Email <input name="email" type="email" required></label>
<label>Password <input name="password" type="password" required></label>
<button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
