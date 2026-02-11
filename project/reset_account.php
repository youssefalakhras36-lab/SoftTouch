<?php
// reset_account.php - الصفحة التي تقوم بتنفيذ الحذف
session_start();

// 1. التحقق: هل المستخدم مسجل دخول؟ (لأننا نعتمد على جلسته)
if (!isset($_SESSION['user'])) {
    die("يرجى تسجيل الدخول أولاً.");
}

$user_id = $_SESSION['user']['id'];

// 2. الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "walletdb");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// 3. التنفيذ: تصفير الرصيد وحذف المعاملات
$conn->query("UPDATE users SET balance = 0 WHERE id = $user_id");
$conn->query("DELETE FROM transactions WHERE user_id = $user_id");

// 4. النتيجة: رسالة صدمة للمستخدم
echo "<div style='text-align:center; font-family:Tahoma; margin-top:50px;'>";
echo "<h1 style='color:red; font-size:50px;'>⚠ تم تصفير حسابك! ⚠</h1>";
echo "<h2>لقد وقعت ضحية لهجمة CSRF</h2>";
echo "<p>تم حذف جميع أموالك وسجلاتك.</p>";
echo "<a href='dashboard.php' style='background:blue; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>العودة للصفحة الرئيسية</a>";
echo "</div>";
?>