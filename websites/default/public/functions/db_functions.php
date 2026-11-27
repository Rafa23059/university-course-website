<?php
function fetchRoles ($pdo){
    $stmt = $pdo->prepare("SELECT * FROM roles"); 
    $stmt->execute();
    $data = $stmt->fetchAll();
    return ($data);
}
function fetchAccounts($pdo){
    $stmt = $pdo->prepare("
        SELECT
            staff.id_staff AS user_id,
            staff.name,
            roles.role_name,
            roles.can_be_deleted
        FROM staff
        INNER JOIN roles
            ON staff.role = roles.idroles
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function fetchSubjects(PDO $pdo) {
    $stmt = $pdo->prepare("
        SELECT id_subjects, subject_name
        FROM subjects
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function addSubject(PDO $pdo, $subjectName) {
    $stmt = $pdo->prepare(
        "INSERT INTO subjects (subject_name, date_created)
         VALUES (:subject_name, NOW())"
    );
    $stmt->execute([
        'subject_name' => $subjectName
    ]);
}
function fetchCourses(PDO $pdo) {
    $stmt = $pdo->prepare("
        SELECT 
            courses.id_courses,
            courses.name AS course_name,
            courses.type,
            courses.lenght,
            courses.part_time,
            courses.description,
            subjects.subject_name
        FROM courses
        LEFT JOIN subjects
            ON courses.subject = subjects.id_subjects
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function fetchSubjectsWithId(PDO $pdo) {
    $stmt = $pdo->prepare("
        SELECT id_subjects, subject_name
        FROM subjects
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function fetchCoursesBySubject(PDO $pdo, $subjectId) {
    $stmt = $pdo->prepare("
        SELECT id_courses, name, type, lenght, part_time
        FROM courses
        WHERE subject = :subject
    ");
    $stmt->execute(['subject' => $subjectId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



