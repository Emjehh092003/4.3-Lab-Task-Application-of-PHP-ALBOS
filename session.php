<?php

session_start();

//initialize session array if not already set
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

/**
 * Adds a user to the session with sanitized input
 * @param string $name
 * @param int $age
 * @param string $email
 * @return int Number of users stored in session
 */
function addUser($name, $age, $email) {
    $name = htmlspecialchars(trim($name));

    $age = filter_var($age, FILTER_VALIDATE_INT);
    if ($age === false) {
        return -1; 
    }

    $email = filter_var(trim($email), FILTER_VALIDATE_EMAIL);
    if ($email === false) {
        return -2;
    }

    $user = [
        'name' => $name,
        'age' => $age,
        'email' => htmlspecialchars($email)
    ];

    $_SESSION['users'][] = $user;

    return count($_SESSION['users']);
}
