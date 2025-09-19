<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['user'] = [
        'name' => $_POST['name'],
        'age' => $_POST['age'],
        'email' => $_POST['email']
    ];
    header("Location: profile.php?view=details");
    exit;
}
?>
<form method="POST">
    Name: <input name="name"><br>
    Age: <input name="age" type="number"><br>
    Email: <input name="email"><br>
    <button type="submit">Submit</button>
</form>

