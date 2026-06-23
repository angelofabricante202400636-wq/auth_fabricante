<?php
include "auth.php";
requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Dashboard</title>
    <link rel="stylesheet" href="report.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Report Dashboard</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="welcome-card">
        <h2>Welcome, <?php echo getUsername(); ?>!</h2>
        <p>You have successfully logged into the system.</p>
    </div>

    <div class="stats">

        <div class="card">
            <h3>Total Users</h3>
            <p>25</p>
        </div>

        <div class="card">
            <h3>Reports Generated</h3>
            <p>12</p>
        </div>

        <div class="card">
            <h3>Admins</h3>
            <p>1</p>
        </div>

    </div>

    <div class="report-section">
        <h2>System Report</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Role</th>
                <th>Status</th>
            </tr>

            <tr>
                <td>1</td>
                <td>admin</td>
                <td>Admin</td>
                <td>Active</td>
            </tr>

            <tr>
                <td>2</td>
                <td>staff1</td>
                <td>Staff</td>
                <td>Active</td>
            </tr>

            <tr>
                <td>3</td>
                <td>staff2</td>
                <td>Staff</td>
                <td>Active</td>
            </tr>

        </table>
    </div>

</div>

</body>
</html>