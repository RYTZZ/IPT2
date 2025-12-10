<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <link rel="stylesheet" href="style2.css">
</head>

<body>
    <div class="overlay"></div>

    <div class="welcome-card">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h2>
        <p>You are now logged in.</p>
        <a class="logout-btn" href="logout.php">Logout</a>
    </div>
</body>
</html>
