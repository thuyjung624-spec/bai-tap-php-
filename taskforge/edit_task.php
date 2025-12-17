<?php
require_once 'core/session_handler.php';
require_once 'core/task_repository.php';

session_handler::enforceLogin();

$intCurrentUserId = session_handler::getUserId();
$strCurrentUsername = session_handler::getUsername();

$objTaskRepo = new task_repository();

$intTaskId = $_GET['id'] ?? 0;
$arrTask = $objTaskRepo->selectTaskById($intTaskId, $intCurrentUserId);

if (!$arrTask) {
    header('Location: home.php');
    exit();
}

$strErrorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $strTitle = trim($_POST['title'] ?? '');
    $strDescription = trim($_POST['description'] ?? '');
    $strDueDate = $_POST['due_date'] ?? '';
    $strStatus = $_POST['status'] ?? 'pending';
    
    if (!empty($strTitle)) {
        $objTaskRepo->updateTask($intTaskId, $intCurrentUserId, $strTitle, $strDescription, $strDueDate, $strStatus);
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
    <title>Sửa công việc - TaskForge</title>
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
            <h2 class="page-title">✏️ Sửa công việc</h2>
            
            <?php if ($strErrorMessage): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($strErrorMessage); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Tiêu đề <span style="color: red;">*</span></label>
                    <input type="text" class="form-input" name="title" value="<?php echo htmlspecialchars($arrTask['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Mô tả</label>
                    <textarea class="form-input" name="description" rows="5"><?php echo htmlspecialchars($arrTask['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Ngày hết hạn</label>
                    <input type="date" class="form-input" name="due_date" value="<?php echo $arrTask['due_date'] ? date('Y-m-d', strtotime($arrTask['due_date'])) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Trạng thái</label>
                    <select class="form-input" name="status">
                        <option value="pending" <?php echo $arrTask['status'] === 'pending' ? 'selected' : ''; ?>>⏳ Chờ xử lý</option>
                        <option value="in_progress" <?php echo $arrTask['status'] === 'in_progress' ? 'selected' : ''; ?>>🔄 Đang thực hiện</option>
                        <option value="completed" <?php echo $arrTask['status'] === 'completed' ? 'selected' : ''; ?>>✅ Hoàn thành</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <a href="home.php" class="btn" style="background: #999; flex: 1;">Hủy</a>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

