<?php
require_once 'functions.php';
require_once 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';   // CHANGED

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

// CHANGED: no HTML below, the view prints it
echo $blade->run('index', [
    'featuredCourses' => $featuredCourses,
    'beginnerCourses' => getCoursesByLevel($featuredCourses, "Beginner"),
    'courseSummaries' => getCourseSummaries($featuredCourses),
    'totalWeeks'      => getTotalWeeks($featuredCourses),
    'categories'      => $categories,
    'resources'       => $resources,
    'search'          => $search,
    'filter'          => $filter,
    'page'            => $page,
    'totalPages'      => $totalPages,
    'totalRecords'    => $totalRecords
]);