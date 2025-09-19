<?php
$justRegistered = isset($_GET['registered']) && $_GET['registered'] == '1';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-body">

    <?php if ($justRegistered): ?>
    <div class="toast">Registration successful! Please log in.</div>
    <script src="js/toast.js"></script>
    <?php endif; ?>

    <div class="login-card">
        <h2>Login</h2>
        <form action="actions/login_process.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Log In</button>
        </form>
        <p class="reg-text">
            Don’t have an account?
            <a href="register.php"><span class="question-text">Register</span></a>
        </p>
    </div>

</body>

</html>