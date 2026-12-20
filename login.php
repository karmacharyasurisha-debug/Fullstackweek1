<?php
require_once 'session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - StudyNest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <h1 class="brand">StudyNest</h1>
    <nav>
      <ul class="nav-links">
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="add.php">Add Resource</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section>
        <h2>Login</h2>

        <?php if ($error): ?>
          <ul class="errors">
            <li><?= htmlspecialchars($error) ?></li>
          </ul>
        <?php endif; ?>

        <form method="post" class="resource-form">
          <input type="text" name="username" placeholder="Username">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Login</button>
        </form>
      </section>
    </div>
  </main>

  <footer>
    <p>StudyNest, a student learning resource platform.</p>
    <small>Built for 5CS045, Week 5 Workshop.</small>
  </footer>

</body>
</html>