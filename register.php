<?php
require_once 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';   // CHANGED

$error = '';
$typed = trim($_POST['username'] ?? '');   // CHANGED

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $typed;
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

// CHANGED: the view prints the HTML
echo $blade->run('register', [
    'error' => $error,
    'old'   => $typed
]);