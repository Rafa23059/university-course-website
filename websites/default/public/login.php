
<!doctype html>
<html>
	<head>
		<title>University of Northampton</title>
		<link rel="stylesheet" href="css/uon.css" />
	</head>
	<body>
		<?php include 'modules/navigation.php'; ?>
		<section></section>
		<main>
    <h1>sign in</h1>
    <form action="database/do_login_check.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required /><br /><br />
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required /><br /><br />
        
        <input type="submit" value="Log In" />
    </form>
		</main>
		<aside>
            <p>We'll support you every step of the way whichever course you choose – providing you with first–class teaching, modern facilities, impressive accommodation and great learning. We have increased focus on seminars or tutorials that allow closer interaction between students and a member of staff in the form of discussion in small groups or one-to-one that mimic practice in the professional world, allowing for experimentation, ideas, and teamwork.</p>

            Applications for 2026 are now open. <a href="">Find your course now.</a>
		</aside>
		<footer>
			&copy; 2025 University of Northampton
		</footer>

	</body>
</html>