<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../coursework.css">
    <title><?=$title?></title>
</head>
<body>
    <header id="admin">
        <div class="container">
            <h1>Film Review Admin Area</h1>
        </div>
    </header>
<nav>
    <div class="container">
    <ul style="display: flex; list-style: none; padding: 0; gap: 15px; align-items: center;">
        
        <?php if (isset($_SESSION['Authorised']) && $_SESSION['Authorised'] == 'Y'): ?>
            <li><a href="reviews.php">Manage Reviews</a></li>
            <li><a href="addreview.php">Add New Review</a></li>
            <li><a href="users.php">Manage Users</a></li>
            <li><a href="films.php">Manage Films</a></li>
            <li><a href="contact.php">Manage Contacts</a></li>
            
            <li style="margin-left: auto;">
                <a href="logout.php" style="color: #dc3545; font-weight: bold;">Logout</a>
            </li>
        <?php endif; ?>

        <li><a href="../reviews.php" style="border-left: 1px solid #ccc; padding-left: 15px;">Public Site</a></li>
        
    </ul>
    </div>
</nav>
    <main class="container">
        <?=$output?>
    </main>
    <footer>&copy; FRD 2026</footer>
</body>
</html>