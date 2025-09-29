<?php
session_start();
require_once '../../controllers/AdminController.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
    exit();
}

$adminController = new AdminController();

// ✅ Xử lý cập nhật vai trò
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'], $_POST['role'])) {
    $userId = intval($_POST['user_id']); // Ép kiểu tránh lỗi SQL Injection
    $role = trim($_POST['role']);

    if (!in_array($role, ['user', 'admin'])) {
        echo json_encode(['success' => false, 'message' => 'Vai trò không hợp lệ']);
        exit();
    }

    $result = $adminController->updateUserRole($userId, $role);

    echo json_encode([
        'success' => $result,
        'message' => $result ? 'Cập nhật vai trò thành công' : 'Cập nhật thất bại'
    ]);
    exit();
}

// ✅ Xử lý khóa/mở khóa tài khoản
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'], $_POST['status'])) {
    $userId = intval($_POST['user_id']); // Đảm bảo ID là số nguyên
    $currentStatus = intval($_POST['status']); // Lấy trạng thái hiện tại
    $newStatus = ($currentStatus == 1) ? 0 : 1; // Đảo trạng thái (1 → 0, 0 → 1)

    $result = $adminController->toggleUserStatus($userId, $newStatus);

    echo json_encode([
        'success' => $result,
        'new_status' => $newStatus,
        'message' => $result ? 'Cập nhật trạng thái thành công' : 'Cập nhật thất bại'
    ]);
    exit();
}

// ❌ Nếu không có hành động hợp lệ
echo json_encode(['success' => false, 'message' => 'Yêu cầu không hợp lệ']);
exit();
