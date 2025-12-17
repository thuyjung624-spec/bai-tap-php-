<?php
require_once 'core/session_handler.php';
require_once 'core/task_repository.php';

session_handler::enforceLogin();

$intCurrentUserId = session_handler::getUserId();
$strCurrentUsername = session_handler::getUsername();

$objTaskRepo = new task_repository();

$strStatusFilter = $_GET['status'] ?? 'all';
$strSortBy = $_GET['sort'] ?? 'due_date';

$strSuccessMessage = '';
$strErrorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operation']) && $_POST['operation'] === 'delete') {
    $intTaskId = $_POST['task_id'] ?? 0;
    $objTaskRepo->deleteTask($intTaskId, $intCurrentUserId);
    $strSuccessMessage = 'Task deleted successfully!';
    header('Location: home.php?status=' . $strStatusFilter . '&sort=' . $strSortBy);
    exit();
}

$arrTaskList = $objTaskRepo->selectAllTasks($intCurrentUserId, $strStatusFilter, $strSortBy);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - TaskForge</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .task-item {
            background: white;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s;
            overflow: hidden;
        }
        .task-item:hover {
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
            transform: translateY(-2px);
        }
        .task-header {
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .task-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            padding: 0 20px;
        }
        .task-content.expanded {
            max-height: 500px;
            padding: 20px;
        }
        .task-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
        }
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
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
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 class="page-title">📋 Danh sách công việc</h2>
                <a href="add_task.php" class="add-btn">
                    ➕ Thêm công việc mới
                </a>
            </div>
            
            <?php if ($strSuccessMessage): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($strSuccessMessage); ?></div>
            <?php endif; ?>
            
            <?php if ($strErrorMessage): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($strErrorMessage); ?></div>
            <?php endif; ?>
            
            <div class="card mb-4" style="background: rgba(255,255,255,0.95); border-radius: 15px; padding: 20px;">
                <div class="row" style="margin: 0;">
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600; color: #555;">🔍 Lọc theo trạng thái</label>
                        <form method="GET" style="display: inline;">
                            <select name="status" class="filter-select" onchange="this.form.submit()" style="width: 100%;">
                                <option value="all" <?php echo $strStatusFilter === 'all' ? 'selected' : ''; ?>>Tất cả</option>
                                <option value="pending" <?php echo $strStatusFilter === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
                                <option value="in_progress" <?php echo $strStatusFilter === 'in_progress' ? 'selected' : ''; ?>>Đang thực hiện</option>
                                <option value="completed" <?php echo $strStatusFilter === 'completed' ? 'selected' : ''; ?>>Hoàn thành</option>
                            </select>
                            <input type="hidden" name="sort" value="<?php echo htmlspecialchars($strSortBy); ?>">
                        </form>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600; color: #555;">📊 Sắp xếp</label>
                        <form method="GET" style="display: inline;">
                            <select name="sort" class="filter-select" onchange="this.form.submit()" style="width: 100%;">
                                <option value="due_date" <?php echo $strSortBy === 'due_date' ? 'selected' : ''; ?>>Ngày hết hạn</option>
                                <option value="created_at" <?php echo $strSortBy === 'created_at' ? 'selected' : ''; ?>>Ngày tạo</option>
                                <option value="title" <?php echo $strSortBy === 'title' ? 'selected' : ''; ?>>Tiêu đề</option>
                            </select>
                            <input type="hidden" name="status" value="<?php echo htmlspecialchars($strStatusFilter); ?>">
                        </form>
                    </div>
                </div>
            </div>
            
            <?php if (empty($arrTaskList)): ?>
                <div class="empty-state" style="background: white; border-radius: 15px; padding: 60px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">📭</div>
                    <p style="font-size: 18px; color: #999;">Chưa có công việc nào. Hãy thêm công việc đầu tiên!</p>
                </div>
            <?php else: ?>
                <div class="task-list-container">
                    <?php foreach ($arrTaskList as $arrTask): ?>
                        <div class="task-item">
                            <div class="task-header" onclick="toggleTask(<?php echo $arrTask['id']; ?>)">
                                <div style="flex: 1;">
                                    <h3 style="margin: 0; color: #333; font-size: 18px;">
                                        <?php echo htmlspecialchars($arrTask['title']); ?>
                                    </h3>
                                    <span class="status-badge status-<?php echo str_replace('_', '-', $arrTask['status']); ?>" style="margin-top: 8px; display: inline-block;">
                                        <?php 
                                            $statusText = [
                                                'pending' => '⏳ Chờ xử lý',
                                                'in_progress' => '🔄 Đang thực hiện',
                                                'completed' => '✅ Hoàn thành'
                                            ];
                                            echo $statusText[$arrTask['status']] ?? $arrTask['status'];
                                        ?>
                                    </span>
                                </div>
                                <div style="font-size: 24px; color: #667eea;">▼</div>
                            </div>
                            <div class="task-content" id="content<?php echo $arrTask['id']; ?>">
                                <?php if ($arrTask['description']): ?>
                                    <p style="color: #666; margin-bottom: 15px;">
                                        <strong>Mô tả:</strong> <?php echo htmlspecialchars($arrTask['description']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($arrTask['due_date']): ?>
                                    <p style="color: #666; margin-bottom: 15px;">
                                        <strong>📅 Ngày hết hạn:</strong> <?php echo date('d/m/Y', strtotime($arrTask['due_date'])); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="task-actions">
                                    <a href="edit_task.php?id=<?php echo $arrTask['id']; ?>" 
                                       class="btn btn-primary btn-sm">
                                        ✏️ Sửa
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa công việc này?');">
                                        <input type="hidden" name="operation" value="delete">
                                        <input type="hidden" name="task_id" value="<?php echo $arrTask['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            🗑️ Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function toggleTask(id) {
            const content = document.getElementById('content' + id);
            content.classList.toggle('expanded');
        }
    </script>
</body>
</html>
