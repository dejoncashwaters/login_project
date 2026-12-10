<?php
// login.php - shows the login form and checks the submitted credentials.
session_start();
require_once 'db.php';

// If the user is already logged in, go straight to the dashboard.
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$username = '';

// Only run the login check when the form has been submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $conn = connect_db();

        // Prepared statement: the username is never placed directly in the SQL,
        // which protects against SQL injection.
        $stmt = mysqli_prepare($conn, 'SELECT username, password_hash FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // Compare the submitted password with the stored hash.
        if ($user && password_verify($password, $user['password_hash'])) {
            // New session ID after login, to prevent session fixation.
            session_regenerate_id(true);
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit();
        }

        // Same message for a wrong username or a wrong password,
        // so the page does not reveal which usernames exist.
        $error = 'Invalid username or password.';
    } catch (mysqli_sql_exception $e) {
        // Log the details, but do not show them to the visitor.
        error_log('Login database error: ' . $e->getMessage());
        $error = 'Could not connect to the database. Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Login</h1>

        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50"
                   value="<?php echo htmlspecialchars($username); ?>" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label class="checkbox">
                <input type="checkbox" id="show-password"> Show password
            </label>

            <button type="submit">Login</button>
        </form>
    </main>
    <script src="script.js"></script>
</body>
</html>
