<?php
session_start();
require 'functions/db_functions.php';
include 'helpers/database_login.php';
?>

<!doctype html>
<html>
<head>
    <title>Make an enquiry</title>
    <?php include 'helpers/header.php'; ?>
</head>
<body>
<?php include 'modules/navigation.php'; ?>
<section></section>
<main>
    <h1>Make an enquiry</h1>

    <form action="database/add_enquiry.php" method="post">

        <label>Your name</label>
        <input type="text" name="name" required>

        <label>Email address</label>
        <input type="email" name="email" required>

        <label>Phone number</label>
        <input type="text" name="phone" required>

        <label>Which course are you enquiring about?</label>
        <select name="course" required>
            <?php
            $courses = fetchCourses($pdo);
            foreach ($courses as $course) {
                echo "<option value='{$course['id_courses']}'>" .
                     htmlspecialchars($course['course_name']) .
                     "</option>";
            }
            ?>
        </select>

        <label>What do you want to ask?</label>
        <textarea name="text" required></textarea>

        <input type="submit" value="Submit enquiry">
    </form>
</main>
<aside>
    <p>
        We'll support you every step of the way whichever course you choose –
        providing you with first–class teaching, modern facilities, impressive
        accommodation and great learning.
    </p>
</aside>
<footer>
    &copy; 2025 University of Northampton
</footer>
</body>
</html>
