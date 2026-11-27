<header>
    <img src="/images/logo.jpg" alt="logo">
    <ul>
        <li><a href="/index.php">Home</a></li>
        <li><a href="/search.php">Search</a></li>

        <li>Subject Areas
            <ul>
                <li><a href="/index.php?view=subject&id=3">Science</a></li>
                <li><a href="/index.php?view=subject&id=2">History</a></li>
                <li><a href="/index.php?view=subject&id=1">Computing</a></li>
            </ul>
        </li>

        <li><a href="/enquiry.php">Make an enquiry</a></li>

        <li>
<?php if (isset($_SESSION['username'])): ?>

    <a href="/management.php"><?= htmlspecialchars($_SESSION['username']) ?></a>

    <?php if ($_SESSION['role'] == 7 || $_SESSION['role'] == 8): ?>
    | <a href="/view_enquiries.php">View enquiries</a>
    <?php endif; ?>

    | <a href="/database/logout.php">Log out</a>

<?php else: ?>

    <a href="/login.php">Log in</a>

<?php endif; ?>
        </li>
    </ul>
</header>
