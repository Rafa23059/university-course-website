<?php
session_start();

if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], [7, 8])) {
    header('Location: /login.php');
    exit;
}
require 'helpers/database_login.php';

$stmt = $pdo->prepare(
    'UPDATE enquiries SET answered = 1, answered_by = ? WHERE id_enquiries = ?'
);
$stmt->execute([
    $_SESSION['username'],
    $_POST['enquiry_id']
]);
header('Location: /view_enquiries.php');
exit;
