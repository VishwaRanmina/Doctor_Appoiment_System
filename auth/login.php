<?php
// auth/login.php
session_start();
require '../config/db.php';

$message = '';

if (isset($_SESSION['user_id'])) {
    // Redirect if already logged in
    switch ($_SESSION['role']) {
        case 'admin': header("Location: ../admin/dashboard.php"); exit;
        case 'doctor': header("Location: ../doctor/dashboard.php"); exit;
        case 'patient': header("Location: ../patient/dashboard.php"); exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $message = '<div class="alert alert-error">Please enter both email and password.</div>';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            
            switch ($user['role']) {
                case 'admin': header("Location: ../admin/dashboard.php"); break;
                case 'doctor': header("Location: ../doctor/dashboard.php"); break;
                case 'patient': header("Location: ../patient/dashboard.php"); break;
                default: header("Location: ../patient/dashboard.php");
            }
            exit;
        } else {
            $message = '<div class="alert alert-error">Invalid email or password.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Doctor-Patient System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-form">
            <h2>Login</h2>
            <?php echo $message; ?>
            
            <form action="login.php" method="POST" id="loginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                
                <button type="submit" class="btn">Login</button>
                
                <div class="link">
                    Don't have an account? <a href="register.php">Register here</a>
                </div>
            </form>
        </div>
    </div>
    <script src="../assets/js/validation.js"></script>
</body>
</html>