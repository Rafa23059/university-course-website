<?php
// connect to the SqL
require '../helpers/database_login.php';

// include helper functions
require '../functions/db_functions.php';

// check the form was submitted and subject name exists in the SQL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject_name'])) {

    // add the new subject inputted  to the database
    addSubject($pdo, $_POST['subject_name']);
}

// redirect back to the management page
header('Location: ../management.php');
exit;
