<?php
session_start();

if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], [7, 8])) {
    header('Location: /login.php');
    exit;
}

require 'helpers/database_login.php';

$stmt = $pdo->prepare("
    SELECT 
        id_enquiries,
        name,
        email,
        phone,
        course,
        text,
        answered,
        answered_by
    FROM enquiries
    ORDER BY answered ASC, id_enquiries DESC  

");
$stmt->execute();
$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html>
<head>
    <title>View enquiries</title>
    <?php include 'helpers/header.php'; ?>
</head>

<body>

<?php include 'modules/navigation.php'; ?>

<section></section>

<main>
    <h1>Enquiries</h1>

    <?php if (empty($enquiries)) { ?>
        <p>No enquiries have been submitted yet.</p>
    <?php } else { ?>

        <?php foreach ($enquiries as $enquiry) { ?>
            <div style="margin-bottom:20px; padding:15px; background:#ddd;">
                <strong>Name:</strong> <?= htmlspecialchars($enquiry['name']) ?><br>
                <strong>Email:</strong> <?= htmlspecialchars($enquiry['email']) ?><br>
                <strong>Phone:</strong> <?= htmlspecialchars($enquiry['phone']) ?><br>
                <strong>Course:</strong> <?= htmlspecialchars($enquiry['course']) ?><br><br>

                <p><strong>Message:</strong></p>
                <p><?= htmlspecialchars($enquiry['text']) ?></p>

                <?php if ((int)$enquiry['answered'] === 0) { ?>
                    <form action="answer_enquiry.php" method="post">
                        <input type="hidden" name="enquiry_id" value="<?= $enquiry['id_enquiries'] ?>">
                        <button type="submit">Mark as answered</button>
                    </form>
                <?php } else { ?>
                    <p><strong>Answered by:</strong> <?= htmlspecialchars($enquiry['answered_by']) ?></p>
                <?php } ?>
            </div>
        <?php } ?>

    <?php } ?>
</main>

</body>
</html>
