<?php
session_start();

$email = '';
$password = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    $validEmail = 'user@example.com';
    $validPassword = 'secret';

    if (empty($errors)) {
        if ($email === $validEmail && $password === $validPassword) {
            $_SESSION['user'] = [
                'id' => 1,
                'email' => $email,
                'name' => 'John Doe'
            ];
            header('Location: profile.php?user=1');
            exit;
        } else {
            $errors[] = "Invalid login credentials.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
    function autoSubmit() {
        const email = document.querySelector('input[name="email"]');
        const password = document.querySelector('input[name="password"]');
        const form = document.querySelector('form');
        let timeout;

        function checkAndSubmit() {
            clearTimeout(timeout);
            if (email.value.trim() !== '' && password.value.trim() !== '') {
                // Delay submission to allow user to finish typing
                timeout = setTimeout(() => {
                    form.submit();
                }, 1000); // 1 second delay
            }
        }

        email.addEventListener('input', checkAndSubmit);
        password.addEventListener('input', checkAndSubmit);
    }

    window.onload = autoSubmit;
</script>


        window.onload = autoSubmit;
    </script>
</head>
<body class="container mt-5">
    <h2>Login</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label>Email:</label>
            <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="mb-3">
            <label>Password:</label>
            <input name="password" type="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</body>
</html>

