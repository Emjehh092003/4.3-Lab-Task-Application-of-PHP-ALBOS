<?php
session_start();

if (!isset($_SESSION['messages'])) {
    $_SESSION['messages'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $message = $_POST['message'];
    $_SESSION['messages'][] = ['name' => $name, 'message' => $message];
}

$filter = $_GET['user'] ?? null;

foreach ($_SESSION['messages'] as $msg) {
    if (!$filter || $msg['name'] === $filter) {
        echo "<p><strong>{$msg['name']}:</strong> {$msg['message']}</p>";
    }
}
?>
<form method="POST">
    Name: <input name="name"><br>
    Message: <textarea name="message"></textarea><br>
    <button type="submit">Post</button>
</form>
