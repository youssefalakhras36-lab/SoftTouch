<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user']['id'];

// اتصال قاعدة البيانات
$conn = new mysqli("localhost","root","","walletdb");
if ($conn->connect_error) { die("فشل الاتصال: " . $conn->connect_error); }

$message = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stored_result = $stmt->get_result()->fetch_assoc();
    $stored_password = $stored_result['password'];

    if($current === $stored_password){
        if($new === $confirm){
            $stmt_update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt_update->bind_param("si", $new, $user_id);
            $message = $stmt_update->execute() ? "✅ تم تغيير كلمة المرور بنجاح!" : "⚠ حدث خطأ أثناء تحديث كلمة المرور.";
        } else { $message = "⚠ كلمة المرور الجديدة غير متطابقة."; }
    } else { $message = "⚠ كلمة المرور الحالية غير صحيحة."; }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تغيير كلمة المرور</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap');

:root{
 --primary:#1d4ed8;
 --secondary:#020617;
 --glass:rgba(255,255,255,.85);
 --text:#020617;
 --muted:#64748b;
 --danger:#dc2626;
 --radius:20px;
 --bg:#f8fafc;
}

/* DARK MODE */
body.dark-mode{
 --primary:#60a5fa;
 --secondary:#111827;
 --glass:rgba(20,20,30,.85);
 --text:#f1f5f9;
 --muted:#94a3b8;
 --bg:#111827;
 background:#111827;
 color:var(--text);
}

*{box-sizing:border-box;}

body{
 margin:0;
 font-family:'Cairo',sans-serif;
 background:radial-gradient(circle at top right,#dbeafe,var(--bg));
 color:var(--text);
 transition: background .3s, color .3s;
}

/* HEADER */
header{
 background:linear-gradient(135deg,#020617,#1e40af);
 color:white;
 padding:50px 20px;
 text-align:center;
 font-size:28px;
 font-weight:800;
 transition: background .3s;
}
body.dark-mode header{
 background:linear-gradient(135deg,#111827,#1e3a8a);
}
header p{ margin-top:10px; opacity:.85; }

/* NAV */
nav{
 background:var(--secondary);
 display:flex;
 justify-content:center;
 gap:5px;
 flex-wrap:wrap;
 margin-bottom:30px;
 transition: background .3s;
}
nav a{
 color:#cbd5f5;
 padding:12px 22px;
 text-decoration:none;
 font-size:14px;
 transition:.3s;
}
nav a:hover{
 background:var(--primary);
 color:white;
 border-radius:8px;
}

/* CONTAINER */
.container{
 width:92%;
 max-width:450px;
 margin:0 auto 50px;
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 padding:30px 25px;
 box-shadow:0 25px 60px rgba(0,0,0,.12);
 text-align:center;
 transition: background .3s, color .3s;
}

/* TITLES */
h2{
 color:var(--primary);
 margin-bottom:25px;
 transition: color .3s;
}

/* INPUTS */
input[type="password"]{
 width:85%;
 padding:14px;
 border:2px solid var(--primary);
 border-radius:12px;
 font-size:16px;
 margin-bottom:15px;
 text-align:center;
 outline:none;
 transition:.3s;
}
input[type="password"]:focus{
 border-color:#2563eb;
 box-shadow:0 0 5px rgba(30,144,255,.5);
}

/* BUTTON */
button{
 background:linear-gradient(135deg,var(--primary),#2563eb);
 color:white;
 border:none;
 padding:14px 25px;
 font-size:16px;
 border-radius:999px;
 cursor:pointer;
 box-shadow:0 12px 25px rgba(37,99,235,.5);
 transition:.3s, transform .3s;
}
button:hover{
 background:#004a99;
 transform:translateY(-2px);
}

/* MESSAGE */
.message{
 margin-top:15px;
 font-size:16px;
 font-weight:700;
}

/* BACK LINK */
a.back{
 display:inline-block;
 margin-top:25px;
 color:var(--primary);
 text-decoration:none;
 font-weight:bold;
 transition:.3s;
}
a.back:hover{
 color:#004a99;
 text-decoration:underline;
}

/* DARK MODE BUTTON */
#darkModeToggle{
 display:block;
 margin:15px auto;
 padding:12px 28px;
 background:linear-gradient(135deg,var(--primary),#2563eb);
 color:white;
 font-size:16px;
 font-weight:700;
 border:none;
 border-radius:999px;
 cursor:pointer;
 box-shadow:0 12px 25px rgba(37,99,235,.5);
 transition:.3s, transform .3s;
}
#darkModeToggle:hover{
 background:#004a99;
 transform:translateY(-2px);
}

@media(max-width:480px){
 input[type="password"]{ width:95%; }
 button, #darkModeToggle{ width:100%; padding:12px 0; }
}
</style>
</head>

<body>

<header>🔒 تغيير كلمة المرور</header>

<nav>
<a href="dashboard.php">الرئيسية</a>
<a href="profile.php">الملف الشخصي</a>
<a href="transactions.php">المعاملات</a>
<a href="reports.php">التقارير</a>
<a href="about.php">حول</a>
<a href="logout.php">تسجيل الخروج</a>
</nav>



<div class="container">
<h2>أدخل كلمة المرور الحالية والجديدة</h2>

<form method="POST" action="">
<input type="password" name="current_password" placeholder="كلمة المرور الحالية" required><br>
<input type="password" name="new_password" placeholder="كلمة المرور الجديدة" required><br>
<input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور الجديدة" required><br>
<button type="submit">تحديث كلمة المرور</button>
</form>

<?php if(!empty($message)): ?>
<p class="message"><?= htmlspecialchars($message); ?></p>
<?php endif; ?>

<a href="dashboard.php" class="back">⬅ العودة إلى الصفحة الرئيسية</a>
</div>

<script>
// Dark Mode toggle
const toggleBtn = document.getElementById('darkModeToggle');

// تطبيق الوضع المحفوظ عند تحميل الصفحة
if(localStorage.getItem('darkMode') === 'enabled'){
 document.body.classList.add('dark-mode');
 toggleBtn.textContent = '☀️ فاتح';
}

toggleBtn.addEventListener('click', () => {
 document.body.classList.toggle('dark-mode');
 if(document.body.classList.contains('dark-mode')){
   localStorage.setItem('darkMode','enabled');
   toggleBtn.textContent = '☀️ فاتح';
 } else {
   localStorage.setItem('darkMode','disabled');
   toggleBtn.textContent = '🌙 دارك مود';
 }
});
</script>

</body>
</html>
