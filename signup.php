<?php
include 'includes/db.php';
if ($_POST) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $password]);
        header('Location: index.php');
        exit();
    } catch (PDOException $e) {
        $error = "Signup failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Student Portal</title>
    <link rel="stylesheet" href="assets/css/assets.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body style="background: var(--gray-50); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
    <div class="form-container" style="width: 100%; max-width: 400px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="color: var(--black); margin-bottom: 8px; font-weight: 600;">Create Account</h2>
            <p style="color: var(--gray-600);">Join the student portal</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Create Account</button>
        </form>
        
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--gray-200);">
            <p style="color: var(--gray-600);">Already have an account? 
                <a href="index.php" style="color: var(--black); text-decoration: none; font-weight: 500;">Sign In</a>
            </p>
        </div>
    </div>
</body>
</html>