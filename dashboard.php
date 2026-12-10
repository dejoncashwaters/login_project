<?php
// dashboard.php - only visible to logged-in users.
session_start();

// Session protection: send anyone who is not logged in back to the login page.
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Stop the browser showing a saved copy of this page after logout.
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <a class="button" href="logout.php">Logout</a>
    </main>
</body>
</html>
