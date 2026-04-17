<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/COMP1841/coursework/coursework.css">
    <title><?= $title ?></title>
</head>

<body>
    <header>
        <div class="container">
            <h1>Film Review Database</h1>
        </div class="container">
    </header>
    <nav>
        <div class="container">
            <ul style="display: flex; list-style: none; padding: 0; gap: 15px; align-items: center;">

            <li><a href="index.php">Home</a></li>
            <li><a href="reviews.php">Film Reviews</a></li>
            <li><a href="contact.php">Contact Us</a></li>

            <div style="margin-left: auto; display: flex; gap: 15px; align-items: center;">

                <?php if (isset($_SESSION['Reviewer_Logged_In']) && $_SESSION['Reviewer_Logged_In'] === true): ?>

                    <span style="color: #ecf0f1; font-weight: bold;">
                        Welcome, <?= htmlspecialchars($_SESSION['Reviewer_Name'], ENT_QUOTES, 'UTF-8') ?>!
                    </span>

                    <li><a href="addreview.php" class="btn" style="background-color: #2ecc71; color: white; font-weight: bold; padding: 8px 15px;">Write a Review</a></li>

                    <li><a href="logout.php" class="btn btn-danger" style="padding: 8px 15px;">Log Out</a></li>

                <?php else: ?>

                    <li><a href="login.php" style="color: #ecf0f1;">Log In</a></li>
                    <li><a href="register.php" class="btn" style="background-color: #f1c40f; color: #333; font-weight: bold;">Sign Up</a></li>

                <?php endif; ?>

                <li><a href="admin/login.php" style="border-left: 1px solid #ccc; padding-left: 15px; color: #ecf0f1;">Admin Login</a></li>
            </div>

        </ul>
    </nav>
    <main class="container">
        <?= $output ?>
    </main>
    <footer>&copy; FRD 2026</footer>
</body>

</html>