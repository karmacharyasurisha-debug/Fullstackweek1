<?php
require_once 'functions.php';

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
        <ul class="resource-list">
          <li><a href="https://www.w3schools.com/css" target="_blank">W3Schools CSS tutorial</a></li>
          <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
          <li><a href="https://flexboxfroggy.com" target="_blank">Flexbox Froggy</a></li>
          <li><a href="https://cssgridgarden.com" target="_blank">CSS Grid Garden</a></li>
        </ul>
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
    <small>Built for 5CS045, Week 2 Workshop.</small>
  </footer>

</body>
</html>