<?php
require_once 'auth_check.php';
require_once 'session_config.php';
require __DIR__ . '/connect.php';


$courses = $pdo->query('SELECT CourseID, Title FROM Course ORDER BY Title')->fetchAll();
$categories = $pdo->query('SELECT CategoryID, CategoryName FROM ResourceCategory ORDER BY CategoryName')->fetchAll();
$courseIds   = array_column($courses, 'CourseID');
$categoryIds = array_column($categories, 'CategoryID');

$errors = [];
$title = '';
$description = '';
$url = '';
$courseId = '';
$categoryId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $url         = trim($_POST['url'] ?? '');
    $courseId    = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);
    $categoryId  = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }

    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    if ($url === '' || mb_strlen($url) > 255
        || !filter_var($url, FILTER_VALIDATE_URL)
        || !in_array($scheme, ['http', 'https'], true)) {
        $errors[] = 'Enter a valid web address starting with http:// or https://.';
    }

    if ($courseId === false || !in_array($courseId, $courseIds, true)) {
        $errors[] = 'Please choose a valid course.';
    }
    if ($categoryId === false || !in_array($categoryId, $categoryIds, true)) {
        $errors[] = 'Please choose a valid category.';
    }

    // ---- Secure image upload ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again (maximum 2 MB).';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Resource (Title, Description, Url, CourseID, CategoryID, ImageFile)
                 VALUES (:title, :description, :url, :course_id, :category_id, :image)'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'url'         => $url,
                'course_id'   => $courseId,
                'category_id' => $categoryId,
                'image'       => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php#resources');
            exit;
        } catch (PDOException $e) {
            // The row was not saved, so remove the file we just moved
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Resource - StudyNest</title>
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
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section>
        <h2>Add Resource</h2>

        <?php if ($errors): ?>
          <ul class="errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="resource-form">
          <label for="title">Title</label>
          <input type="text" id="title" name="title" maxlength="100"
                 value="<?= htmlspecialchars($title) ?>">

          <label for="description">Description</label>
          <input type="text" id="description" name="description" maxlength="255"
                 value="<?= htmlspecialchars($description) ?>">

          <label for="url">Web address (URL)</label>
          <input type="text" id="url" name="url" maxlength="255"
                 placeholder="https://example.com"
                 value="<?= htmlspecialchars($url) ?>">

          <label for="course_id">Course</label>
          <select id="course_id" name="course_id">
            <option value="">-- Choose a course --</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= (int) $c['CourseID'] ?>"
                <?= (string) $courseId === (string) $c['CourseID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['Title']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <label for="category_id">Category</label>
          <select id="category_id" name="category_id">
            <option value="">-- Choose a category --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['CategoryID'] ?>"
                <?= (string) $categoryId === (string) $cat['CategoryID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['CategoryName']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
          <input type="file" id="file" name="file"
                 accept="image/jpeg,image/png,image/webp">

          <button type="submit">Add</button>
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