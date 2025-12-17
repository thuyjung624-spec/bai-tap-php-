<?php
require_once 'core/session_handler.php';
require_once 'core/user_repository.php';

session_handler::startSession();

if (session_handler::checkAuthentication()) {
    header('Location: home.php');
    exit();
}

$strErrorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $strUsername = trim($_POST['username'] ?? '');
    $strPassword = $_POST['password'] ?? '';
    
    if (empty($strUsername) || empty($strPassword)) {
        $strErrorMessage = 'Please enter both username and password.';
    } else {
        $objUserRepo = new user_repository();
        $arrUserData = $objUserRepo->validateCredentials($strUsername, $strPassword);
        
        if ($arrUserData) {
            session_handler::setUserData($arrUserData['id'], $arrUserData['username']);
            header('Location: home.php');
            exit();
        } else {
            $strErrorMessage = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Organizer</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1 class="auth-title">Login</h1>
            
            <?php if ($strErrorMessage): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($strErrorMessage); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" class="form-input" id="username" name="username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-input" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="register.php" class="link-text">Don't have an account? Register here</a>
            </div>
        </div>
    </div>
</body>
</html>

