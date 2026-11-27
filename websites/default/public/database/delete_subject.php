<?php
// connect to the database
include '../helpers/database_login.php';

// check request got sent using POST method 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // preparing thE SQL statement to delete a subject
    $stmt = $pdo->prepare("
        DELETE FROM subjects
        WHERE id_subjects = :id
    ");

    // run the verify using the subject id from the form
    $stmt->execute([
        'id' => $_POST['subject_id']
    ]);
}

// redirect back to the management page
header('Location: ../management.php');
exit;
