<?php
// 💡 أضف هذا الجزء مؤقتاً لتصحيح الأخطاء الحرجة
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

session_start();
header('Content-Type: application/json');

// معالجة تسجيل الخروج (Logout)
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = array();
    session_destroy();
    header('Location: index.html');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$action = $_POST['action'] ?? '';

// ------------------------------------
// معالجة التسجيل (Register)
// ------------------------------------
if ($action === 'register') {
    // استخدام trim لتنظيف المدخلات
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $role = trim($_POST['role'] ?? 'user'); 

    if (empty($name) || empty($email) || empty($pass) || empty($role)) {
         echo json_encode(['success' => false, 'message' => 'جميع حقول التسجيل مطلوبة.']);
         exit;
    }
    
    // تشفير كلمة السر
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT); 
    
    // حفظ البيانات في users.txt
    $data = "$name,$email,$hashed_pass,$role\n"; 
    
    // ✅ التحقق من نجاح عملية الكتابة (لتحديد مشكلة الأذونات)
    if (file_put_contents("users.txt", $data, FILE_APPEND) === false) {
        // رسالة واضحة في حال فشل الكتابة بسبب الأذونات
        echo json_encode(['success' => false, 'message' => 'فشل في حفظ البيانات. تأكد من أذونات ملف users.txt.']);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'تم التسجيل بنجاح!']);
    exit;

// ------------------------------------
// معالجة الدخول (Login)
// ------------------------------------
} elseif ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (empty($email) || empty($pass)) {
         echo json_encode(['success' => false, 'message' => 'جميع حقول الدخول مطلوبة.']);
         exit;
    }
    
    // إذا لم يكن الملف موجودًا أصلاً للدخول
    if (!file_exists('users.txt')) {
        echo json_encode(['success' => false, 'message' => 'لا يوجد مستخدمون مسجلون. قم بالتسجيل أولاً.']);
        exit;
    }

    $users = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($users as $user) {
        $parts = explode(",", $user);
        
        if (count($parts) < 4) continue; 
        
        // تنظيف البيانات المقروءة للتأكد من المقارنة الصحيحة
        $name = trim($parts[0]);
        $mail = trim($parts[1]);
        $hashed = trim($parts[2]);
        $role = trim($parts[3]);

        if ($mail == $email && password_verify($pass, $hashed)) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = $role;

            echo json_encode(['success' => true, 'message' => "تم تسجيل الدخول! أهلاً " . $name, 'name' => $name, 'role' => $role]);
            exit;
        }
    }

    echo json_encode(['success' => false, 'message' => 'البريد أو كلمة السر غير صحيحة.']);
    exit;

} else {
    echo json_encode(['success' => false, 'message' => 'العملية غير محددة.']);
}
?>