<?php
require_once 'core/session_handler.php';
require_once 'core/user_repository.php';

session_handler::startSession();

if (session_handler::checkAuthentication()) {
    header('Location: home.php');
    exit();
}

$strErrorMessage = '';
$strSuccessMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $strUsername = trim($_POST['username'] ?? '');
    $strEmail = trim($_POST['email'] ?? '');
    $strPassword = $_POST['password'] ?? '';
    $strConfirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($strUsername) || empty($strPassword)) {
        $strErrorMessage = 'Username and password are required.';
    } elseif ($strPassword !== $strConfirmPassword) {
        $strErrorMessage = 'Passwords do not match.';
    } elseif (strlen($strPassword) < 6) {
        $strErrorMessage = 'Password must be at least 6 characters long.';
    } else {
        $objUserRepo = new user_repository();
        
        if ($objUserRepo->usernameAlreadyExists($strUsername)) {
            $strErrorMessage = 'Username is already taken.';
        } elseif (!empty($strEmail) && $objUserRepo->emailAlreadyExists($strEmail)) {
            $strErrorMessage = 'Email is already registered.';
        } else {
            try {
                $objUserRepo->insertUser($strUsername, $strEmail ?: null, $strPassword);
                $strSuccessMessage = 'Registration successful! You can now login.';
            } catch (Exception $e) {
                $strErrorMessage = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Organizer</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1 class="auth-title">Create Account</h1>
            
            <?php if ($strErrorMessage): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($strErrorMessage); ?></div>
            <?php endif; ?>
            
            <?php if ($strSuccessMessage): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($strSuccessMessage); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" class="form-input" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email (Optional)</label>
                    <input type="email" class="form-input" id="email" name="email">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-input" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input type="password" class="form-input" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="login.php" class="link-text">Already have an account? Login here</a>
            </div>
        </div>
    </div>
</body>
</html>

