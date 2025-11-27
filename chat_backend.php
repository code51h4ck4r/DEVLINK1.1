<?php
session_start();
require_once 'includes/db.php';
header('Content-Type: application/json; charset=utf-8');


$action = $_POST['action'] ?? $_GET['action'] ?? '';
if ($action === 'post') {
if (empty($_SESSION['user_id'])) {
http_response_code(403);
echo json_encode(['error' => 'Not authenticated']);
exit;
}
$msg = trim($_POST['message'] ?? '');
if ($msg === '') { echo json_encode(['ok' => true]); exit; }
$stmt = $mysqli->prepare('INSERT INTO messages (user_id, message) VALUES (?, ?)');
$stmt->bind_param('is', $_SESSION['user_id'], $msg);
$stmt->execute();
echo json_encode(['ok' => true]);
exit;
}


if ($action === 'fetch') {
$since = $_GET['since'] ?? 0; // timestamp
$limit = 100;
$q = $mysqli->prepare('SELECT m.id, m.message, m.created_at, u.username FROM messages m JOIN users u ON m.user_id = u.id WHERE m.id > ? ORDER BY m.id ASC LIMIT ?');
$q->bind_param('ii', $since, $limit);
$q->execute();
$res = $q->get_result();
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
echo json_encode(['messages' => $rows]);
exit;
}


echo json_encode(['error' => 'No action']);
