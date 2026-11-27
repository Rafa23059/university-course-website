<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 7) {
    header('Location: login.php');
    exit;
}
require 'functions/db_functions.php';
include 'helpers/database_login.php';
?>

<!doctype html>
<html>
	<head>
		<title>University of Northampton</title>
		<?php include 'helpers/header.php'; ?>
	</head>
	<body>
		<?php include 'modules/navigation.php'; ?>
		<section></section>
		<main>

<form action="database/add_user.php" method="post" style="margin-bottom:20px;">

    <label>
        Username<br>
        <input type="text" name="name" required>
    </label>

    <label>
        Password<br>
        <input type="password" name="password" required>
    </label>

    <label>
        Role<br>
        <select name="role">
            <?php
            $roles = fetchRoles($pdo);
            foreach ($roles as $role) {
                echo "<option value='{$role['idroles']}'>" .
                     htmlspecialchars($role['role_name']) .
                     "</option>";
            }
            ?>
        </select>
    </label>

    <button type="submit">Create User</button>
</form>

<?php $users = fetchAccounts($pdo); ?>
<?php foreach ($users as $user): ?>
    <div style="margin-bottom:10px;">
        <strong><?= htmlspecialchars($user['name']) ?></strong>
        — <?= htmlspecialchars($user['role_name']) ?>

        <?php if ($user['can_be_deleted'] == 1): ?>
            <form action="database/delete_user.php" method="post" style="display:inline;">
                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                <button type="submit">Delete</button>
            </form>
        <?php else: ?>
            (locked)
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<hr>

<h2>Manage Subjects</h2>

<form action="database/add_subject.php" method="post">
    <input type="text" name="subject_name" required>
    <button type="submit">Add Subject</button>
</form>

<?php $subjects = fetchSubjectsWithId($pdo); ?>
<?php foreach ($subjects as $subject): ?>
    <div style="margin-bottom:10px;">
        <?= htmlspecialchars($subject['subject_name']) ?>

        <form action="database/delete_subject.php" method="post" style="display:inline;">
            <input type="hidden" name="subject_id" value="<?= $subject['id_subjects'] ?>">
            <button type="submit">Delete</button>
        </form>
    </div>
<?php endforeach; ?>

<hr>

<h2>Add Course</h2>

<form action="database/add_course.php" method="post">
    <label>
        Course name<br>
        <input type="text" name="name" required>
    </label>

    <label>
        Length (years)<br>
        <input type="text" name="lenght">
    </label>

    <label>
        Subject area<br>
        <select name="subject">
            <?php
            $subjects = fetchSubjectsWithId($pdo);
            foreach ($subjects as $subject) {
                echo "<option value='{$subject['id_subjects']}'>" .
                     htmlspecialchars($subject['subject_name']) .
                     "</option>";
            }
            ?>
        </select>
    </label>

    <label>
        Course type<br>
        <select name="type">
            <option value="BSc">BSc</option>
            <option value="BA">BA</option>
            <option value="MSc">MSc</option>
            <option value="MA">MA</option>
        </select>
    </label>

    <label>
        Part time availability<br>
        <select name="part_time">
            <option value="0">No</option>
            <option value="1">Yes</option>
        </select>
    </label>

    <label>
        Course description<br>
        <textarea name="description"></textarea>
    </label>

    <button type="submit">Add Course</button>
</form>
		</main>

		<aside>
            <p>We'll support you every step of the way whichever course you choose – providing you with first–class teaching, modern facilities, impressive accommodation and great learning.</p>
		</aside>

		<footer>
			&copy; 2025 University of Northampton
		</footer>
	</body>
</html>
