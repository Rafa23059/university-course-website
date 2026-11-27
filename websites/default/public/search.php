<?php
require 'helpers/database_login.php';
require 'functions/db_functions.php';

$perPage = 10; 

$page = 1;
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $page = (int)$_GET['page'];
}
$offset = ($page - 1) * $perPage;
?>
<!doctype html>
<html>
<head>
    <title>Search courses</title>
    <?php include 'helpers/header.php'; ?>
</head>
<body>

<?php include 'modules/navigation.php'; ?>

<section></section>
<main>

<h1>Search courses</h1>
<form method="get">
   <div class="form-box">
    <p>Part time</p>
    <select name="part_time">
        <option value="">Any</option>
        <option value="1">Yes</option>
        <option value="0">No</option>
    </select>
</div>

<div class="form-box">
    <p>Subject area</p>
    <select name="subject">
        <option value="">Any</option>
        <?php
        $subjects = fetchSubjectsWithId($pdo);
        foreach ($subjects as $subject) {
            echo "<option value='{$subject['id_subjects']}'>" .
                 htmlspecialchars($subject['subject_name']) .
                 "</option>";
        }
        ?>
    </select>
</div>

<div class="form-box">
    <p>Course type</p>
    <select name="type">
        <option value="">Any</option>
        <option value="Undergraduate">Undergraduate</option>
        <option value="Postgraduate">Postgraduate</option>
    </select>
</div>

<div class="form-box">
    <p>Course duration (years)</p>
    <select name="years">
        <option value="">Any</option>
        <?php
        for ($i = 1; $i <= 7; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>
</div>

<div style="clear:both"></div>

<button type="submit" style="padding:12px 35px; font-size:1.1em;">
    Search
</button>
</form>

<?php
if (!empty($_GET)) {
    $sql = "SELECT * FROM courses WHERE 1=1";
    $params = [];

    if (!empty($_GET['subject'])) {
        $sql .= " AND subject = ?";
        $params[] = $_GET['subject'];
    }

    if (!empty($_GET['type'])) {
        $sql .= " AND type = ?";
        $params[] = $_GET['type'];
    }

    if (!empty($_GET['years'])) {
        $sql .= " AND lenght LIKE ?";
        $params[] = $_GET['years'] . '%';
    }

    if (isset($_GET['part_time']) && $_GET['part_time'] !== '') {
        $sql .= " AND part_time = ?";
        $params[] = $_GET['part_time'];
    }

    $countSql = "SELECT COUNT(*) FROM courses WHERE 1=1";
    $countParams = $params;

    if (!empty($_GET['subject'])) {
        $countSql .= " AND subject = ?";
    }
    if (!empty($_GET['type'])) {
        $countSql .= " AND type = ?";
    }
    if (!empty($_GET['years'])) {
        $countSql .= " AND lenght LIKE ?";
    }
    if (isset($_GET['part_time']) && $_GET['part_time'] !== '') {
        $countSql .= " AND part_time = ?";
    }

    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $totalCourses = $countStmt->fetchColumn();
    $totalPages = ceil($totalCourses / $perPage);

    $sql .= " LIMIT $perPage OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if (!empty($courses)) { ?>
    <h2>Search results</h2>

    <?php foreach ($courses as $course) { ?>
        <div style="margin-bottom:15px; padding:10px; background:#ddd;">
            <strong><?= htmlspecialchars($course['name']) ?></strong><br>
            <?= htmlspecialchars($course['type']) ?> —
            <?php if (!empty($course['lenght'])) { ?>
                <?= htmlspecialchars($course['lenght']) ?> years
                <p>Part time: <?= ($course['part_time'] == 1) ? 'Yes' : 'No' ?></p>
            <?php } else { ?>
                duration not specified
            <?php } ?>
        </div>
    <?php } ?>

    <?php if ($totalPages > 1) { ?>
        <p>
            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                    <?= $i ?>
                </a>
            <?php } ?>
        </p>
    <?php } ?>

<?php } else { ?>
    <p>No courses match your search.</p>
<?php } ?>

<?php } ?>

</main>

<aside>
    <p>Use the form above to search for courses.</p>
</aside>

<footer>
    &copy; 2025 University of Northampton
</footer>
</body>
</html>
