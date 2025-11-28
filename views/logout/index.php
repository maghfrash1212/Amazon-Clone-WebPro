<?php
session_start();

// مسح كل بيانات الجلسة
$_SESSION = [];

// حذف الكوكيز الخاصة بالجلسة (اختياري)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// إنهاء الجلسة
session_destroy();

// إعادة توجيه للهوم بعد تسجيل الخروج
header("Location: /AmazonProject/public/index.php");
exit();
?>
