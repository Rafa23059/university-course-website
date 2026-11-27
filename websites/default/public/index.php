<?php
session_start();

$pdo = new PDO(
    'mysql:host=mysql;port=3306;dbname=as1;charset=utf8mb4',
    'student',
    'student',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$view = $_GET['view'] ?? 'home';

function navOut() {
    echo '<header>
    <img src="/images/logo.jpg" alt="logo">
    <ul>
        <li><a href="/index.php">Home</a></li>
        <li><a href="/search.php">Search</a></li>

        <li>Subject Areas
            <ul>
                <li><a href="/index.php?view=subject&id=1">Computing</a></li>
                <li><a href="/index.php?view=subject&id=2">History</a></li>
                <li><a href="/index.php?view=subject&id=3">Science</a></li>
            </ul>
        </li>

        <li><a href="/enquiry.php">Make an enquiry</a></li>

        <li>';
    if (isset($_SESSION['username'])) {
        echo '<a href="/management.php">' . htmlspecialchars($_SESSION['username']) . '</a>';
        if (isset($_SESSION['role']) && ($_SESSION['role'] == 7 || $_SESSION['role'] == 8)) {
            echo ' | <a href="/view_enquiries.php">View enquiries</a>';
        }
        echo ' | <a href="/database/logout.php">Log out</a>';
    } else {
        echo '<a href="/login.php">Log in</a>';
    }
    echo '</li>
    </ul>
</header>';
}
function homeContent($pdo) {
    $stmt = $pdo->prepare("
        SELECT 
            courses.id_courses,
            courses.name AS course_name,
            courses.type,
            courses.lenght,
            courses.part_time,
            subjects.subject_name
        FROM courses
        LEFT JOIN subjects
            ON courses.subject = subjects.id_subjects
    ");
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<h1>University of Northampton</h1>
    <em>Supporting aspiration, creating opportunities, delivering impact</em>

    <p>
        We offer an extensive support throughout your studies. We have a range of support and services available to help ensure that your time at the University is as enjoyable and rewarding as possible.
    </p>

    <h2>Our Courses</h2>

    <ul>';
    foreach ($courses as $course) {
        echo '<li>
            <strong>
                <a href="/course.php?id=' . $course['id_courses'] . '">'
                    . htmlspecialchars($course['course_name']) .
                '</a>
            </strong><br>
            Subject: ' . htmlspecialchars($course['subject_name'] ?? '') . '<br>
            Type: ' . htmlspecialchars($course['type'] ?? '') . '<br>
            Lenght: ' . htmlspecialchars($course['lenght'] ?? '') . '<br>
            ' . (!empty($course['part_time']) ? 'Part-time' : 'Full-time') . '
        </li>';
    }
    echo '</ul>';
}
function subjectContent($pdo, $subjectId) {
    $titles = [1 => 'Computing', 2 => 'History', 3 => 'Science'];
    $paras = [
        1 => 'The Computing subject is all about computers and technology.',
        2 => 'The History subject focuses on past events, societies and cultures.',
        3 => 'The Science subject is based on nature but it can in forms of computing like computer science.'
    ];
    $perPage = 10;
    $pageNum = 1;

    if (isset($_GET['page']) && is_numeric($_GET['page'])) {
        $pageNum = (int)$_GET['page'];
        if ($pageNum < 1) $pageNum = 1;
    }
    $offset = ($pageNum - 1) * $perPage;

    $stmt = $pdo->prepare("
        SELECT id_courses, name, part_time
        FROM courses
        WHERE subject = :subject
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':subject', $subjectId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $countStmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM courses 
        WHERE subject = :subject
    ");
    $countStmt->execute(['subject' => $subjectId]);
    $totalCourses = (int)$countStmt->fetchColumn();
    $totalPages = (int)ceil($totalCourses / $perPage);

    echo '<h1>' . htmlspecialchars($titles[$subjectId] ?? 'Subject') . '</h1>
    <p>' . htmlspecialchars($paras[$subjectId] ?? '') . '</p>
    <ul>';
    foreach ($courses as $course) {
        echo '<li>
            <a href="/course.php?id=' . $course['id_courses'] . '">'
                . htmlspecialchars($course['name']) .
            '</a>
            <p>Part time: ' . ((int)$course['part_time'] === 1 ? 'Yes' : 'No') . '</p>
        </li>';
    }
    echo '</ul>';
    if ($totalPages > 1) {
        echo '<p>';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<a href="/index.php?view=subject&id=' . $subjectId . '&page=' . $i . '">'
                . $i .
            '</a> ';
        }
        echo '</p>';
    }
}
echo '<!doctype html>
<html>
<head>
    <title>University of Northampton</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/uon.css">
</head>
<body>';
navOut();

echo '<section></section><main>';
if ($view === 'subject' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    subjectContent($pdo, (int)$_GET['id']);
    echo '</main></body></html>';
    exit;
}
homeContent($pdo);

echo '</main>
<aside>
    <p>
        We\'ll support you every step of the way whichever course you choose.
    </p>
</aside>
<footer>
    &copy; 2025 University of Northampton
</footer>
</body>
</html>';
