<?php
require_once 'functions.php';
require_once 'session_config.php';
require __DIR__ . '/connect.php';



$search  = trim($_GET['q'] ?? '');
$filter  = filter_var($_GET['category'] ?? '', FILTER_VALIDATE_INT);
$filter  = ($filter !== false && $filter > 0) ? $filter : null;
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 5;


$categories = $pdo->query(
    'SELECT CategoryID, CategoryName FROM ResourceCategory ORDER BY CategoryName'
)->fetchAll();


$where  = [];
$params = [];

if ($search !== '') {
    $where[] = '(r.Title LIKE :search1 OR r.Description LIKE :search2)';
    $params['search1'] = '%' . $search . '%';
    $params['search2'] = '%' . $search . '%';
}
if ($filter !== null) {
    $where[] = 'r.CategoryID = :category';
    $params['category'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Resource r JOIN ResourceCategory c ON c.CategoryID = r.CategoryID';


$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;


$sql = 'SELECT r.ResourceID, r.Title, r.Description, r.Url, r.ImageFile, c.CategoryName'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// ---- Courses (still the Week 2 array) ----
$featuredCourses = [
  [
    "title" => "Web Development",
    "description" => "HTML, CSS and JavaScript basics.",
    "image" => "images/web.jpg",
    "alt" => "Browser window showing a web page layout",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "Databases",
    "description" => "Tables, queries and joins in MySQL.",
    "image" => "images/database.jpg",
    "alt" => "Database cylinders next to a table of student marks",
    "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
  ],
  [
    "title" => "Programming",
    "description" => "Variables, loops and functions.",
    "image" => "images/code.jpg",
    "alt" => "Lines of colourful program code in an editor",
    "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
  ],
  [
    "title" => "Mathematics",
    "description" => "Algebra, statistics and numerical methods.",
    "image" => "images/math.jpg",
    "alt" => "Maths equations written on a chalkboard",
    "category" => ["Level" => "Advanced", "Length" => "4 weeks"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyNest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <h1 class="brand">StudyNest</h1>
    <nav>
      <ul class="nav-links">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Watch and Listen</a></li>
        <li><a href="#news">Announcements</a></li>
        <li><a href="add.php">Add Resource</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section id="courses">
        <h2>Courses</h2>
        <p>Pick a subject and start learning at your own pace.</p>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span class="card-meta"><?= $course["category"]["Level"] ?> &middot; <?= $course["category"]["Length"] ?></span>
              <a href="#">View course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span class="card-meta"><?= $course["category"]["Level"] ?> &middot; <?= $course["category"]["Length"] ?></span>
              <a href="#">View course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>

        <form method="get" action="index.php#resources" class="search-form">
          <input type="search" name="q" placeholder="Search resources"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['CategoryID'] ?>"
                <?= $filter === (int) $cat['CategoryID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['CategoryName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#resources">Reset</a>
        </form>

        <p class="result-count"><?= $totalRecords ?> resource(s) found</p>

        <?php if (!$resources): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <ul class="resource-list">
          <?php foreach ($resources as $resource): ?>
            <li>
              <?php if (!empty($resource['ImageFile'])): ?>
                <img src="uploads/<?= rawurlencode($resource['ImageFile']) ?>"
                     alt="" width="120">
              <?php endif; ?>
              <a href="<?= htmlspecialchars($resource['Url']) ?>" target="_blank" rel="noopener">
                <?= htmlspecialchars($resource['Title']) ?>
              </a>
              <small><?= htmlspecialchars($resource['Description']) ?></small>
              <small class="cat-tag"><?= htmlspecialchars($resource['CategoryName']) ?></small>
              <span class="actions">
                <a href="edit.php?id=<?= (int) $resource['ResourceID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $resource['ResourceID'] ?>">Delete</a>
              </span>
            </li>
          <?php endforeach; ?>
        </ul>

        <?php if ($totalPages > 1): ?>
          <nav class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++):
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== null) {
                  $linkParams['category'] = $filter;
              }
              $link = 'index.php?' . http_build_query($linkParams) . '#resources';
            ?>
              <a href="<?= htmlspecialchars($link) ?>"
                 class="<?= $i === $page ? 'current' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
      </section>

      <section id="media">
        <h2>Watch and Listen</h2>
        <div class="media-grid">
          <figure>
            <img src="images/desk.jpg" alt="A tidy desk with a laptop, lamp, notebook and plant">
            <figcaption>Set up a calm study space before you start.</figcaption>
          </figure>
          <div>
            <h3>Intro video</h3>
            <video controls>
              <source src="media/intro.mp4" type="video/mp4">
              Your browser does not support video.
            </video>
          </div>
          <div class="audio-box">
            <h3>Focus chime</h3>
            <audio controls>
              <source src="media/tip.mp3" type="audio/mpeg">
              Your browser does not support audio.
            </audio>
          </div>
        </div>
      </section>

      <section id="news">
        <h2>Announcements</h2>
        <p>New study guides are added every Monday.</p>
      </section>

    </div>

    <aside>
      <h2>Study Tips</h2>
      <ul>
        <li>Study in 25-minute blocks.</li>
        <li>Take short breaks.</li>
        <li>Review notes the same day.</li>
      </ul>
    </aside>
  </main>

  <footer>
    <p>StudyNest, a student learning resource platform.</p>
    <small>Built for 5CS045, Week 4 Workshop.</small>
  </footer>

</body>
</html>