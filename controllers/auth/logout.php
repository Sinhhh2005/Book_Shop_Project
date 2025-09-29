<?php
session_start();
session_unset();
session_destroy();
header("Location: /book_apps/Books_shop/views/auth/login.php"); // Thay BASE_URL bằng đường dẫn tuyệt đối
exit();
?>
