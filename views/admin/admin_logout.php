<?php
session_start();
session_destroy(); // Hủy session
header("Location: /book_apps/Books_shop/views/auth/login.php"); // Chuyển hướng về trang login
exit();
