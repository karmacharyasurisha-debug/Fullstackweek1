<?php
require_once 'auth_check.php';
require_once 'session_config.php';
require __DIR__ . '/connect.php';


$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT ResourceID, Title, ImageFile FROM Resource WHERE ResourceID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resource WHERE ResourceID = :id');
        $del->execute(['id' => $id]);

        // Row deleted, so delete its image file too
        if (!empty($record['ImageFile'])) {
            $path = __DIR__ . '/uploads/' . basename($record['ImageFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php#resources');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Resource - StudyNest</title>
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
        <h2>Delete Resource</h2>

        <?php if ($error): ?>
          <p class="errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
          <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

        <form method="post" class="resource-form">
          <button type="submit">Yes, delete</button>
          <a href="index.php#resources">Cancel</a>
        </form>
      </section>
    </div>
  </main>

  <footer>
    <p>StudyNest, a student learning resource platform.</p>
    <small>Built for 5CS045, Week 4 Workshop.</small>
  </footer>

</body>
</html>