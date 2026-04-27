<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$identifier || !$password) {
        redirect('login.php', 'Please enter your email/phone and password.', 'error');
    }

    // Try to find user by email or phone
    $user = null;

    // Check if identifier is email
    if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->execute([$identifier]);
        $user = $stmt->fetch();
    } else {
        // Treat as phone (digits only)
        $phone = preg_replace('/[^0-9]/', '', $identifier);
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch();
    }

    // Also allow login by username (optional but useful for admin)
    if (!$user) {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->execute([$identifier]);
        $user = $stmt->fetch();
    }

    // Verify password
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            redirect('admin/dashboard.php', 'Welcome back, Admin!', 'success');
        } else {
            redirect('index.php', 'Login successful!', 'success');
        }
    } else {
        redirect('login.php', 'Invalid credentials. Try email, phone, or username.', 'error');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Innovex</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/global.css">
</head>
<body>
    <div class="login-container">
        <h2>Login to Innovex</h2>
        <?php showFlash(); ?>

        <form method="POST">
            <input type="text" name="identifier" placeholder="Email, Phone, or Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="register.php">Register here</a></p>
        <!-- No separate admin login link -->
    </div>
</body>
</html>