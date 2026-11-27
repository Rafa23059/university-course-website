<?php
session_start();
require 'functions/db_functions.php';
include 'helpers/database_login.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid subject');
}

$subjectId = (int) $_GET['id'];

$perPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    "SELECT subject_name, description
     FROM subject_area
     WHERE id_subject = :id"
);
$stmt->execute(['id' => $subjectId]);
$subject = $stmt->fetch();

if (!$subject) {
    die('Subject not found');
}

$stmt = $pdo->prepare(
    "SELECT id_courses, name, type, lenght, part_time
     FROM course
     WHERE id_subject = :id
     LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':id', $subjectId, PDO::PARAM_INT);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$courses = $stmt->fetchAll();

$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM course WHERE id_subject = :id"
);
$countStmt->execute(['id' => $subjectId]);
$totalCourses = $countStmt->fetchColumn();
$totalPages = ceil($totalCourses / $perPage);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($subject['subject_name']) ?></title>
    <link rel="stylesheet" href="uon.css">
</head>
<body>

<?php include 'modules/navigation.php'; ?>

<main>
    <h1><?= htmlspecialchars($subject['subject_name']) ?></h1>

    <?php if (!empty($subject['description'])): ?>
        <p><?= htmlspecialchars($subject['description']) ?></p>
    <?php endif; ?>

    <ul>
        <?php foreach ($courses as $course): ?>
            <li>
                <a href="course.php?id=<?= $course['id_courses'] ?>">
                    <?= htmlspecialchars($course['name']) ?>
                </a>
                (<?= htmlspecialchars($course['type']) ?>,
                <?= htmlspecialchars($course['lenght']) ?> years,
                <?= $course['part_time'] ? 'Part time available' : 'Full time only' ?>)
            </li>
        <?php endforeach; ?>
    </ul>

    <?php if ($totalPages > 1): ?>
        <p>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="subject.php?id=<?= $subjectId ?>&page=<?= $i ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </p>
    <?php endif; ?>
</main>

</body>
</html>
