<?php
require_once 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';   // CHANGED

$error = '';
$username = trim($_POST['username'] ?? '');   // CHANGED

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

// CHANGED: the view prints the HTML
echo $blade->run('login', [
    'error' => $error,
    'old'   => $username
]);