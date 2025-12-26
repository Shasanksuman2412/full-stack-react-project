<?php
session_start();
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: student/" . ($role === 'admin' ? '../admin/admin_details.php' : 'dashboard.php'));
    exit();
}

include 'includes/db.php';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: student/" . ($user['role'] === 'admin' ? '../admin/admin_details.php' : 'dashboard.php'));
        exit();
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Portal</title>
    <link rel="stylesheet" href="assets/css/assets.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body style="background: var(--gray-50); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
    <div class="form-container" style="width: 100%; max-width: 400px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="color: var(--black); margin-bottom: 8px; font-weight: 600;">Welcome Back</h2>
            <p style="color: var(--gray-600);">Sign in to your account</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Sign In</button>
        </form>
        
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--gray-200);">
            <p style="color: var(--gray-600);">Don't have an account? 
                <a href="signup.php" style="color: var(--black); text-decoration: none; font-weight: 500;">Sign Up</a>
            </p>
        </div>
    </div>
</body>
</html>