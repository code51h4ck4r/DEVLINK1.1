<?php
session_start();
if (empty($_SESSION['user_id'])) {
header('Location: login.php');
exit;
}
?>
<!doctype html>
<html lang="en">
<head>

<style>
.chat-window {
    width: 100%;
    height: 420px;
    background: #ffffff;
    border-radius: 10px;
    border: 1px solid #e8e8e8;
    padding: 15px;
    overflow-y: scroll;
    display: flex;
    flex-direction: column;
    gap: .5rem;
}
</style>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Chat — DevSite</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<nav class="topnav">
<a href="index.html">HOME</a>
<a href="chat.php">CHAT</a>
<a href="logout.php">LOGOUT (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
</nav>


<main class="container">
<h1>Live Chat</h1>
<div id="chatWindow" class="chat-window"></div>
<form id="chatForm" class="chat-form">
<input id="msg" autocomplete="off" placeholder="Type a message" required />
<button style="margin-top: 40px;" type="submit">SEND</button>
</form>
</main>


<script src="scripts.js"></script>
</body>
</html>
