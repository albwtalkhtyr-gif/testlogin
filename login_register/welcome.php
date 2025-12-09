<?php
session_start();
// التحقق مما إذا كان المستخدم قد سجل الدخول

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // إذا لم يكن مسجلاً، قم بتحويله إلى صفحة الدخول
    header('Location: index.html');
    exit;
}

// الحصول على اسم المستخدم والدور من الجلسة
$userName = htmlspecialchars($_SESSION['user_name'] ?? 'مستخدم');
$userRole = htmlspecialchars($_SESSION['user_role'] ?? 'غير محدد');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة الترحيب</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(to right, #e2e2e2, #c9d6ff);
            font-family: 'Poppins', sans-serif;
            color: #333;
            flex-direction: column;
            text-align: center;
        }
        .welcome-box {
            background: #ffffff;
            padding: 40px 60px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 3em;
            color: #7494ec;
            margin-bottom: 10px;
        }
        p {
            margin-top: 10px;
            font-size: 1.2em;
        }
        .role-tag {
            display: inline-block;
            background: #ffc107;
            color: #333;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 10px;
        }
        a.logout-btn {
            display: block;
            margin-top: 30px;
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        a.logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>مرحباً بك، <?php echo $userName; ?>!</h1>
        <p>لقد تم تسجيل دخولك بنجاح إلى النظام.</p>
        <p> the flag is :CTFKR{i am senator } </p>
        <div class="role-tag">دورك: <?php echo $userRole; ?></div>
        <a href="auth_handler.php?action=logout" class="logout-btn">تسجيل الخروج</a>
    </div>
</body>
</html>
