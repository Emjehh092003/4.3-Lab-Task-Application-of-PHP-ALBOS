<?php
session_start();


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);


$participant = ($id !== null && $id !== false && isset($_SESSION['participants'][$id]))
    ? $_SESSION['participants'][$id]
    : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Participant Details</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-..." crossorigin="anonymous">
</head>
<body class="container mt-5">
    <?php if ($participant): ?>
        <h1>Participant Details</h1>
        <ul class="list-group">
            <li class="list-group-item"><strong>Name</strong>: <?= htmlspecialchars($participant["name"], ENT_QUOTES, 'UTF-8') ?></li>
            <li class="list-group-item"><strong>Email</strong>: <?= htmlspecialchars($participant["email"], ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
    <?php else: ?>
        <div class="alert alert-warning">
            <strong>Participant not found.</strong> Please check the ID or register a new participant.
        </div>
    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary mt-3">Register Another</a>
</body>
</html>