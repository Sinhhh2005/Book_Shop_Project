<?php
require_once '../../controllers/AdminController.php';
$adminController = new AdminController();
$users = $adminController->getUsers();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Người dùng</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Danh sách Người dùng</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên người dùng</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <input type="hidden" class="user-id" value="<?= htmlspecialchars($user['id']) ?>">
                    <select class="role-select">
                        <option value="user" <?= ($user['role'] === 'user') ? 'selected' : '' ?>>Người dùng</option>
                        <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <button class="update-role-btn">Lưu</button>
                    <div class="status-message"></div>
                </td>
                <td class="status-column"><?= $user['status'] == 1 ? 'Hoạt động' : 'Bị khóa' ?></td>
                <td>
                    <input type="hidden" class="user-status" value="<?= $user['status'] ?>">
                    <button class="update-status-btn"><?= $user['status'] == 1 ? 'Khóa' : 'Mở khóa' ?></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<script>
        $(document).ready(function () {
            $('.update-role-btn').click(function () {
                let row = $(this).closest('tr');
                let userId = row.find('.user-id').val();
                let newRole = row.find('.role-select').val();
                let statusMessage = row.find('.status-message');

                $.ajax({
                    url: '../../controllers/AdminController.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ action: 'updateUserRole', user_id: userId, role: newRole }),
                    success: function (response) {
                        statusMessage.text(response.message).css('color', response.success ? 'green' : 'red');
                    }
                });
            });

            $('.update-status-btn').click(function () {
                let row = $(this).closest('tr');
                let userId = row.find('.user-id').val();
                let currentStatus = row.find('.user-status').val();
                let newStatus = currentStatus == 1 ? 0 : 1;
                let statusColumn = row.find('.status-column');
                let button = $(this);

                $.ajax({
                    url: '../../controllers/AdminController.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ action: 'toggleUserStatus', user_id: userId, status: currentStatus }),
                    success: function (response) {
                        if (response.success) {
                            row.find('.user-status').val(newStatus);
                            statusColumn.text(newStatus == 1 ? 'Hoạt động' : 'Bị khóa');
                            button.text(newStatus == 1 ? 'Khóa' : 'Mở khóa');
                        }
                    }
                });
            });
        });
    </script>