<?php
session_start();

// Prevent cached versions after logout/navigation
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// Redirect if user is not logged in or malformed
if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];

// Safe access with defaults to avoid notices
$name  = htmlspecialchars((string)($user['name']  ?? ''), ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars((string)($user['email'] ?? ''), ENT_QUOTES, 'UTF-8');
$age   = htmlspecialchars((string)($user['age']   ?? ''), ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light px-3">
    <a class="navbar-brand" href="index.php">EventApp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
            aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item active"><a class="nav-link" href="profile.php">Profile</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
        <a href="register.php" class="btn btn-primary">Register Another</a>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-3">Welcome, <?php echo $name; ?>!</h2>
    <div class="card">
        <div class="card-body">
            <p class="mb-2"><strong>Email:</strong> <?php echo $email; ?></p>
            <p class="mb-0"><strong>Age:</strong> <?php echo $age; ?></p>
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
