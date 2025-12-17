<?php
require_once 'core/session_handler.php';
require_once 'core/task_repository.php';

session_handler::enforceLogin();

$intCurrentUserId = session_handler::getUserId();
$strCurrentUsername = session_handler::getUsername();

$objTaskRepo = new task_repository();

$strErrorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $strTitle = trim($_POST['title'] ?? '');
    $strDescription = trim($_POST['description'] ?? '');
    $strDueDate = $_POST['due_date'] ?? '';
    
    if (!empty($strTitle)) {
        $objTaskRepo->insertTask($intCurrentUserId, $strTitle, $strDescription, $strDueDate);
        header('Location: home.php');
        exit();
    } else {
        $strErrorMessage = 'Tiêu đề công việc là bắt buộc.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm công việc - TaskForge</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="home.php" class="navbar-brand">⚡ TaskForge</a>
            <div class="navbar-user">
                <span class="user-greeting">Xin chào, <?php echo htmlspecialchars($strCurrentUsername); ?>!</span>
                <a href="logout.php" class="btn btn-danger btn-sm">Đăng xuất</a>
            </div>
        </div>
    </nav>
    
    <div class="container-wrapper">
        <div class="main-content">
            <h2 class="page-title">➕ Thêm công việc mới</h2>
            
            <?php if ($strErrorMessage): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($strErrorMessage); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Tiêu đề <span style="color: red;">*</span></label>
                    <input type="text" class="form-input" name="title" placeholder="Nhập tiêu đề công việc" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Mô tả</label>
                    <textarea class="form-input" name="description" rows="5" placeholder="Nhập mô tả chi tiết (tùy chọn)"></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Ngày hết hạn</label>
                    <input type="date" class="form-input" name="due_date">
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <a href="home.php" class="btn" style="background: #999; flex: 1;">Hủy</a>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Thêm công việc</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

