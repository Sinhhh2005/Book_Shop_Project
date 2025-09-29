<?php
class SearchHistoryModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function saveSearchHistory($userId, $keyword) {
        if (empty($userId) || empty($keyword)) {
            return false;
        }

        try {
            // Kiểm tra nếu từ khóa đã có trong 5 phút gần nhất
            $stmt = $this->pdo->prepare("SELECT id FROM search_history WHERE user_id = :user_id AND keyword = :keyword AND created_at >= NOW() - INTERVAL 5 MINUTE");
            $stmt->execute([
                'user_id' => $userId,
                'keyword' => $keyword
            ]);

            if ($row = $stmt->fetch()) {
                // Nếu đã tồn tại, cập nhật thời gian tìm kiếm gần nhất
                $updateStmt = $this->pdo->prepare("UPDATE search_history SET created_at = NOW() WHERE id = :id");
                return $updateStmt->execute(['id' => $row['id']]);
            } else {
                // Nếu chưa tồn tại, chèn mới
                $insertStmt = $this->pdo->prepare("INSERT INTO search_history (user_id, keyword, created_at) VALUES (:user_id, :keyword, NOW())");
                return $insertStmt->execute([
                    'user_id' => $userId,
                    'keyword' => $keyword
                ]);
            }
        } catch (Exception $e) {
            error_log("Lỗi khi lưu lịch sử tìm kiếm: " . $e->getMessage());
            return false;
        }
    }

    public function getSearchHistory($userId, $limit = 10) {
        try {
            $stmt = $this->pdo->prepare("SELECT keyword, created_at FROM search_history WHERE user_id = :user_id ORDER BY created_at DESC LIMIT ?");
            $stmt->bindValue(1, intval($limit), PDO::PARAM_INT);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Lỗi khi lấy lịch sử tìm kiếm: " . $e->getMessage());
            return [];
        }
    }
}
?>
