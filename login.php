<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([trim($_POST['username'] ?? '')]);

    $user = $stmt->fetch();

    // Check the password
    if ($user && password_verify(
        $_POST['password'] ?? '',
        $user['password']
    )) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">
        <h1>StudyHub</h1>
        <p>Your Learning Journey Starts Here</p>
    </div>
</header>

<main>
    <div class="resource-form-container">

        <h2>Login to Your Account</h2>

        <?php if ($error): ?>
            <p class="form-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" class="resource-form">

            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter your username"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <p style="text-align: center; margin-top: 20px;">
            Don't have an account?
            <a href="register.php" class="back-link">Register here</a>
        </p>

        <a href="index.php" class="back-link">Back to Home</a>

    </div>
</main>

</body>
</html>
