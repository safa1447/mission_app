<?php
session_start();
ob_start(); 

// 1. الاتصال بقاعدة البيانات
require_once 'config/Database.php';
$database = new Database();
$db = $database->getConnection();

// 2. تحديد الأكشن الحالي
$action = $_GET['action'] ?? 'dashboard';

// 3. منطق تسجيل الخروج
if ($action === 'logout') {
    session_destroy();
    header("Location: index.php?action=login");
    exit();
}

// 4. معالجة صفحة تسجيل الدخول
if ($action === 'login') {
    $auth_error = "";

    if (isset($_SESSION['user_id'])) {
        header("Location: index.php?action=dashboard");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user = $_POST['username'] ?? '';
        $pass = $_POST['password'] ?? '';

        $stmt = $db->prepare("SELECT * FROM users WHERE username = :user LIMIT 1");
        $stmt->execute(['user' => $user]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($userData && password_verify($pass, $userData['password_hash'])) {
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['full_name'] = $userData['full_name'];
            // تأكد من تخزين الرتبة في الجلسة لتجنب خطأ Undefined key
            $_SESSION['user_role'] = $userData['role'] ?? 'user';
            
            header("Location: index.php?action=dashboard");
            exit();
        } else {
            $auth_error = "خطأ في اسم المستخدم أو كلمة المرور!";
        }
    }
    include 'views/login.php';
} 

else {
    // 5. حماية المسارات
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?action=login");
        exit();
    }

    // تعريف المتغيرات من الجلسة بأمان
    $username = $_SESSION['username'] ?? 'ضيف';
    $user_role = $_SESSION['user_role'] ?? 'user'; // هذا يحل مشكلة الـ Warning

    // 6. تضمين الهيكل الخارجي (Layout)
    include 'views/layout/header_top.php';
    include 'views/layout/sidebar.php';
    
    echo '<button id="mobile-sidebar-btn" class="mobile-sidebar-btn"><i class="fa-solid fa-bars-staggered"></i></button>';
    echo '<main class="main-content">';
    include 'views/layout/navbar.php';

    // 7. منطقة توجيه الصفحات الداخلية
    switch ($action) {
        case 'dashboard':
            // جلب الإحصائيات العامة
            $count_missions = $db->query("SELECT COUNT(*) FROM missions")->fetchColumn() ?: 0;
            $count_employees = $db->query("SELECT COUNT(*) FROM employees")->fetchColumn() ?: 0;
            $total_budget = $db->query("SELECT SUM(total_cost_dzd) FROM missions")->fetchColumn() ?: 0;

            // جلب آخر 5 مأموريات مع الربط الصحيح
            // ملاحظة: تم استخدام e.full_name بدلاً من full_name_ar لتطابق ملف الـ SQL الخاص بك
            $query = "SELECT m.order_num, m.total_cost_dzd, m.transport_type, 
                             e.full_name AS employee_name, 
                             c.name_ar AS city_name
                      FROM missions m 
                      LEFT JOIN employees e ON m.employee_id = e.id 
                      LEFT JOIN cities c ON m.city_id = c.id 
                      ORDER BY m.order_num DESC LIMIT 5";
            
            $stmt = $db->query($query);
            $recent_missions = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

            include 'views/dashboard.php';
            break;

        case 'missions':
            // تصحيح الاستعلام ليتناسب مع عمود full_name في جدول employees
            $query = "SELECT m.*, e.full_name, c.name_ar as city_name 
                      FROM missions m 
                      LEFT JOIN employees e ON m.employee_id = e.id 
                      LEFT JOIN cities c ON m.city_id = c.id
                      ORDER BY m.created_at DESC";
            $missions = $db->query($query)->fetchAll(PDO::FETCH_ASSOC) ?: []; 
            include 'views/missions.php';
            break;

        case 'users':
            if ($user_role !== 'admin') { header("Location: index.php"); exit(); }
            $users = $db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC) ?: [];
            include 'views/users.php';
            break;

        case 'employees':
            $employees = $db->query("SELECT * FROM employees ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC) ?: [];
            include 'views/employees.php';
            break;
        case 'add_employee_submit':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $db->prepare("INSERT INTO employees (full_name, position, nin, id_card_num, issue_date, issued_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['full_name'], 
            $_POST['position'], 
            $_POST['nin'], 
            $_POST['id_card_num'], 
            $_POST['issue_date'], 
            $_POST['issued_by']
        ]);
        header("Location: index.php?action=employees");
        exit();
    }
    break;

case 'delete_employee':
    $id = $_GET['id'] ?? 0;
    $db->prepare("DELETE FROM employees WHERE id = ?")->execute([$id]);
    header("Location: index.php?action=employees");
    exit();
    break;
// --- إدارة بطاقات الوقود ---
        case 'fuel_cards':
            // استعلام يجلب البطاقات مع إجمالي مبالغ الشحن لكل بطاقة
            $query = "SELECT c.*, (SELECT IFNULL(SUM(amount), 0) FROM fuel_refills WHERE card_id = c.id) as total_charged 
                      FROM fuel_cards c ORDER BY c.id DESC";
            $fuel_cards = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
            include 'views/fuel_cards.php';
            break;

        case 'save_fuel_card':
    if ($user_role === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cn = trim($_POST['card_number']);
        $sn = trim($_POST['serial_number']);

        // فحص هل رقم البطاقة أو الرقم التسلسلي موجود مسبقاً لمنع الـ Fatal Error
        $check = $db->prepare("SELECT COUNT(*) FROM fuel_cards WHERE card_number = ? OR serial_number = ?");
        $check->execute([$cn, $sn]);
        
        if ($check->fetchColumn() > 0) {
            // إذا وجد تكرار، نعود للصفحة مع رسالة خطأ بدلاً من توقف النظام
            header("Location: index.php?action=fuel_cards&error=duplicate");
            exit();
        }

        // إذا لم يوجد تكرار، نقوم بالإدخال
        $sql = "INSERT INTO fuel_cards (holder_name, card_number, serial_number, balance, expiry_date) VALUES (?, ?, ?, ?, ?)";
        $db->prepare($sql)->execute([$_POST['holder_name'], $cn, $sn, $_POST['balance'], $_POST['expiry_date']]);
        header("Location: index.php?action=fuel_cards&success=added");
        exit();
    }
    break;

        case 'save_refill':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // إضافة سجل شحن وتحديث رصيد البطاقة
                $db->prepare("INSERT INTO fuel_refills (card_id, amount, refill_date) VALUES (?, ?, ?)")
                   ->execute([$_POST['card_id'], $_POST['amount'], $_POST['refill_date']]);
                $db->prepare("UPDATE fuel_cards SET balance = balance + ? WHERE id = ?")
                   ->execute([$_POST['amount'], $_POST['card_id']]);
                header("Location: index.php?action=fuel_cards&success=refilled");
                exit();
            }
            break;
        case 'vehicles':
            $vehicles = $db->query("SELECT * FROM vehicles ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC) ?: [];
            include 'views/vehicles.php';
            break;

        case 'garage':
            if ($user_role !== 'admin') { header("Location: index.php"); exit(); }
            $inventory = $db->query("SELECT * FROM garage_inventory ORDER BY quantity ASC")->fetchAll(PDO::FETCH_ASSOC) ?: [];
            include 'views/garage.php';
            break;

        case 'settings':
            include 'views/settings.php';
            break;

        default:
            header("Location: index.php?action=dashboard");
            break;
    }
    echo '</main>'; // إغلاق وسم main
}
ob_end_flush();
?>