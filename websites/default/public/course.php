<?php
session_start();
require 'functions/db_functions.php';
include 'helpers/database_login.php';

if (!isset($_GET['id'])) {
    die('Course not found');
}
$id = $_GET['id'];
$stmt = $pdo->prepare("
    SELECT 
        courses.id_courses,
        courses.name,
        courses.description AS description,
        courses.type,
        courses.lenght,
        courses.part_time,
        subjects.subject_name
    FROM courses
    LEFT JOIN subjects 
        ON courses.subject = subjects.id_subjects
    WHERE courses.id_courses = :id
");
$stmt->execute(['id' => $id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die('Course not found');
}
?>
<!doctype html>
<html>
<head>
    <title><?= htmlspecialchars($course['name']) ?></title>
    <?php include 'helpers/header.php'; ?>
</head>
<body>
    <?php include 'modules/navigation.php'; ?>
    <main>
    <h1><?= htmlspecialchars($course['name']) ?></h1>

    <p><strong>Subject:</strong> <?= htmlspecialchars($course['subject_name']) ?></p>
    <p><strong>Type:</strong> <?= htmlspecialchars($course['type']) ?></p>
    <p><strong>Lenght:</strong> <?= htmlspecialchars($course['lenght']) ?></p>
    <p><strong>Mode:</strong> <?= $course['part_time'] ? 'Part-time' : 'Full-time' ?></p>
    <p><strong>Description:</strong></p>
    <p><?= nl2br($course['description']) ?></p>
</main>
</body>
</html>
