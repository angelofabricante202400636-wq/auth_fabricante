<?php
include "auth.php";
requireLogin();

if(isAdmin()): ?>
    <a href="report.php">View Reports</a>
<?php endif; ?>


<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <div class="content">
        <h1>Welcome <?php echo getUsername(); ?></h1>
        <a class="logout-btn" href="logout.php">Logout</a>
    </div>

</body>
</html>