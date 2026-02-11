<?php
session_start();

// تفعيل إظهار الأخطاء لمعرفة المشكلة (يمكنك إيقافها لاحقاً بوضع 0)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// 1. الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "walletdb");
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// ==========================================
// 2. كود معالجة الهجمة (حذف حقيقي خاص بالمستخدم الحالي فقط)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'real_hack') {
    
    // تنفيذ الحذف (تحديث الرصيد لصفر + حذف السجلات)
    $conn->query("UPDATE users SET balance = 0 WHERE id = $user_id");
    $conn->query("DELETE FROM transactions WHERE user_id = $user_id");
    
    // (اختياري) حذف الفئات والميزانيات إذا أردت تصفير كل شيء
    $conn->query("DELETE FROM categories WHERE user_id = $user_id");
    $conn->query("DELETE FROM budgets WHERE user_id = $user_id");

    echo "done"; // كلمة السر للجافاسكريبت
    exit; // توقف هنا
}

// ==========================================
// 3. جلب البيانات للعرض
// ==========================================

// بيانات المستخدم
$sql_user = "SELECT balance, username FROM users WHERE id=?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user_data = $stmt_user->get_result()->fetch_assoc();
$balance = $user_data['balance'];
$username = $user_data['username'];

// آخر العمليات
$sql_tx = "SELECT date, type, amount, status FROM transactions WHERE user_id=? ORDER BY date DESC LIMIT 5";
$stmt_tx = $conn->prepare($sql_tx);
$stmt_tx->bind_param("i", $user_id);
$stmt_tx->execute();
$result_tx = $stmt_tx->get_result();

// الملخص (إجماليات)
$sql_summary = "SELECT 
SUM(CASE WHEN type='سحب' THEN amount ELSE 0 END) AS total_expense,
SUM(CASE WHEN type='إيداع' THEN amount ELSE 0 END) AS total_income,
MAX(amount) AS max_tx,
COUNT(*) AS total_tx,
AVG(CASE WHEN type='سحب' THEN amount ELSE NULL END) AS avg_expense
FROM transactions WHERE user_id=?";
$stmt_sum = $conn->prepare($sql_summary);
$stmt_sum->bind_param("i", $user_id);
$stmt_sum->execute();
$summary = $stmt_sum->get_result()->fetch_assoc();

$total_expense = $summary['total_expense'] ?? 0;
$total_income = $summary['total_income'] ?? 0;
$max_tx = $summary['max_tx'] ?? 0;
$total_tx = $summary['total_tx'] ?? 0;
$avg_expense = $summary['avg_expense'] ?? 0;

// الرسم البياني (تم تصحيح الخطأ هنا)
$sql_chart = "SELECT 
DATE_FORMAT(date,'%Y-%m-%d %H:%i') as date_label,
CASE WHEN type='سحب' THEN amount ELSE 0 END as expense,
CASE WHEN type='إيداع' THEN amount ELSE 0 END as income
FROM transactions WHERE user_id=? ORDER BY date ASC";
$stmt_chart = $conn->prepare($sql_chart);
$stmt_chart->bind_param("i", $user_id);
$stmt_chart->execute();
// التصحيح: استخدام $stmt_chart بدلاً من $stmt
$res_chart = $stmt_chart->get_result(); 

$chart_labels = [];
$chart_expense = [];
$chart_income = [];
while($row = $res_chart->fetch_assoc()){
  $chart_labels[] = $row['date_label'];
  $chart_expense[] = $row['expense'];
  $chart_income[] = $row['income'];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>Smart Wallet Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
 --primary:#1d4ed8;
 --accent:#2563eb;
 --secondary:#0f172a;
 --bg:#f1f5f9;
 --glass:rgba(255,255,255,.85);
 --text:#020617;
 --muted:#64748b;
 --danger:#dc2626;
 --radius:20px;
 --shadow:0 25px 60px rgba(0,0,0,.12);
}

*{box-sizing:border-box;}

body{
 font-family:'Cairo',sans-serif;
 background:var(--bg);
 margin:0;
 color:var(--text);
}

/* Dark Mode */
body.dark-mode{
 --primary:#3b82f6;
 --accent:#2563eb;
 --secondary:#f1f5f9;
 --bg:#111827;
 --glass:rgba(20,20,30,.85);
 --text:#f1f5f9;
 --muted:#94a3b8;
 --danger:#f87171;
 --shadow:0 15px 40px rgba(0,0,0,.5);
 background:var(--bg);
}

body.dark-mode header{
 background:linear-gradient(135deg,#111827,#1e3a8a);
}

body.dark-mode nav{
 background:#111827;
}

body.dark-mode .card{
 background:var(--glass);
 color:var(--text);
}

body.dark-mode table{
 background:var(--glass);
 color:var(--text);
}

body.dark-mode tr:hover{
 background:rgba(255,255,255,0.05);
}

body.dark-mode .actions button{
 background:linear-gradient(135deg,var(--primary),var(--accent));
 box-shadow:0 15px 40px rgba(37,99,235,.7);
 color:white;
}

/* HEADER */
header{
 background:linear-gradient(135deg,#020617,#1e40af);
 color:white;
 padding:50px 20px;
 text-align:center;
 position:relative;
 overflow:hidden;
}
header::after{
 content:"";
 position:absolute;
 inset:0;
 background:url("data:image/svg+xml,%3Csvg width='100' height='100' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='50' cy='50' r='1' fill='%23ffffff22'/%3E%3C/svg%3E");
}
header h1{
 margin:0;
 font-size:36px;
 font-weight:800;
 position:relative;
 z-index:2;
}
header p{
 margin-top:10px;
 opacity:.85;
 position:relative;
 z-index:2;
}

/* NAV */
nav{
 background:#020617;
 display:flex;
 justify-content:center;
 gap:5px;
 flex-wrap:wrap;
 padding:5px;
}
nav a{
 color:#cbd5f5;
 padding:10px 18px;
 text-decoration:none;
 font-size:14px;
 transition:.3s;
}
nav a:hover{
 background:var(--primary);
 color:white;
 border-radius:8px;
}
nav button{
 background:#2563eb;
 color:white;
 border:none;
 padding:5px 12px;
 border-radius:8px;
 cursor:pointer;
 font-size:12px;
 transition:.3s;
}
nav button:hover{
 background:#1d4ed8;
}

/* CONTAINER */
.container{
 width:92%;
 max-width:1400px;
 margin:60px auto;
}

/* CARDS */
.cards{
 display:grid;
 grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
 gap:26px;
 margin-bottom:55px;
}
.card{
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 padding:30px 22px;
 box-shadow:var(--shadow);
 position:relative;
 transition:.35s;
}
.card::before{
 content:"";
 position:absolute;
 top:0;right:0;
 width:6px;height:100%;
 background:linear-gradient(to bottom,var(--primary),#60a5fa);
 border-radius:0 var(--radius) var(--radius) 0;
}
.card h3{
 margin:0;
 font-size:14px;
 color:var(--muted);
}
.card p{
 margin-top:18px;
 font-size:30px;
 font-weight:800;
 color:var(--primary);
}

/* ACTIONS */
.actions{
 display:flex;
 justify-content:center;
 gap:18px;
 flex-wrap:wrap;
 margin-bottom:60px;
}
.actions button{
 background:linear-gradient(135deg,var(--primary),var(--accent));
 color:white;
 padding:15px 38px;
 border:none;
 border-radius:999px;
 font-size:14px;
 cursor:pointer;
 box-shadow:0 18px 40px rgba(37,99,235,.55);
 transition:.3s;
}
.actions button:hover{
 transform:translateY(-4px);
}

/* CHART */
canvas{
 background:var(--glass);
 backdrop-filter:blur(10px);
 padding:30px;
 border-radius:var(--radius);
 box-shadow:var(--shadow);
 margin-bottom:50px;
}

/* TABLE */
table{
 width:100%;
 background:var(--glass);
 backdrop-filter:blur(10px);
 border-radius:var(--radius);
 overflow:hidden;
 box-shadow:var(--shadow);
 margin-bottom:50px;
}
th{
 background:linear-gradient(135deg,#020617,#1e40af);
 color:white;
 padding:18px;
 font-size:14px;
}
td{
 padding:16px;
 font-size:14px;
 border-bottom:1px solid #e5e7eb;
}
tr:last-child td{border-bottom:none}
tr:hover{background:#f8fafc}

/* FOOTER */
footer{
 margin-top:80px;
 padding:25px;
 background:white;
 text-align:center;
 color:var(--muted);
 border-top:1px solid #e5e7eb;
}

@media(max-width:768px){
 header h1{font-size:24px}
 .card p{font-size:22px}
}
</style>
</head>

<body>

<header>
<h1>مرحباً، <?=htmlspecialchars($username)?> 👋</h1>
<p>لوحة تحكم مالية احترافية لإدارة أموالك بثقة</p>
</header>

<nav>
<a href="profile.php">الملف الشخصي</a>
<a href="transactions.php">المعاملات</a>
<a href="reports.php">التقارير</a>
<a href="about.php">حول</a>
<a href="logout.php">تسجيل الخروج</a>
<button id="darkModeToggle">🌙 غامق</button>
</nav>

<div class="container">

<div class="cards">
<div class="card"><h3>الرصيد الحالي</h3><p><?=number_format($balance,2)?> JOD</p></div>
<div class="card"><h3>إجمالي المصاريف</h3><p><?=number_format($total_expense,2)?> JOD</p></div>
<div class="card"><h3>إجمالي الإيرادات</h3><p><?=number_format($total_income,2)?> JOD</p></div>
<div class="card"><h3>أكبر عملية</h3><p><?=number_format($max_tx,2)?> JOD</p></div>
<div class="card"><h3>عدد العمليات</h3><p><?=$total_tx?></p></div>
<div class="card"><h3>متوسط المصاريف</h3><p><?=number_format($avg_expense,2)?> JOD</p></div>
</div>

<div class="actions">
    <button onclick="location.href='deposit.php'">إيداع</button>
    <button onclick="location.href='withdraw.php'">سحب</button>
    <button onclick="location.href='salary.php'">الراتب الشهري</button>
    <button onclick="location.href='categories.php'">تخصيص الراتب</button>
</div>

<canvas id="financeChart"></canvas>

<table>
<tr><th>التاريخ</th><th>النوع</th><th>المبلغ</th><th>الحالة</th></tr>
<?php while($row=$result_tx->fetch_assoc()): ?>
<tr style="color:<?=($row['type']=='سحب')?'var(--danger)':'#020617'?>">
<td><?=$row['date']?></td>
<td><?=$row['type']?></td>
<td><?=number_format($row['amount'],2)?> JOD</td>
<td><?=$row['status']?></td>
</tr>
<?php endwhile; ?>
</table>

</div>

<footer>© <?=date("Y")?> Smart Wallet</footer>

<script>
new Chart(document.getElementById('financeChart'),{
 type:'line',
 data:{
  labels:<?=json_encode($chart_labels)?>,
  datasets:[
   {label:'المصاريف',data:<?=json_encode($chart_expense)?>,borderColor:'#dc2626',tension:.4},
   {label:'الإيرادات',data:<?=json_encode($chart_income)?>,borderColor:'#2563eb',tension:.4}
  ]
 }
});

const toggleBtn = document.getElementById('darkModeToggle');
if(localStorage.getItem('darkMode') === 'enabled'){
    document.body.classList.add('dark-mode');
    toggleBtn.textContent = '☀️ فاتح';
} else {
    document.body.classList.remove('dark-mode');
    toggleBtn.textContent = '🌙 غامق';
}
toggleBtn.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    if(document.body.classList.contains('dark-mode')){
        localStorage.setItem('darkMode','enabled');
        toggleBtn.textContent = '☀️ فاتح';
    } else {
        localStorage.setItem('darkMode','disabled');
        toggleBtn.textContent = '🌙 غامق';
    }
});
</script>

<?php if (($current_mode = $_SESSION['mode'] ?? 'weak') === 'weak'): ?>

<div id="trapPopup" style="display:none; position:fixed; bottom:20px; right:20px; background:#fff9c4; border:3px dashed #fbc02d; padding:20px; width:350px; text-align:center; z-index:99999; box-shadow:0 10px 30px rgba(0,0,0,0.2); border-radius:15px; font-family:sans-serif;">
    <div style="font-size:40px; margin-bottom:10px;">🎉</div>
    <h2 style="color:#d32f2f; margin:0; font-size:24px; font-weight:bold;">مكافأة فورية!</h2>
    <h3 style="color:#333; margin:10px 0; font-size:18px;">أنت الزائر المحظوظ!</h3>
    <p style="color:#555; font-size:14px;">اضغط لاستلام 1000 دينار فوراً في محفظتك.</p>
    
    <button id="claimBtn" onclick="executeRealHack()" style="background:#d32f2f; color:white; border:none; padding:12px 25px; font-size:18px; font-weight:bold; border-radius:30px; cursor:pointer; margin-top:10px; box-shadow:0 4px 0 #b71c1c; transition:transform 0.1s;">
        💰 استلام الجائزة
    </button>
</div>

<div onclick="resetSystem()" style="position:fixed; bottom:0; left:0; width:30px; height:30px; z-index:999999; cursor:pointer;" title="Reset Hack For Me"></div>

<script>
    // تحديد مفتاح التخزين الخاص بهذا المستخدم فقط
    var currentUserId = "<?php echo $user_id; ?>";
    var storageKey = "isHacked_" + currentUserId;

    window.addEventListener('load', function() {
        // التحقق باستخدام المفتاح الخاص
        if (localStorage.getItem(storageKey) === 'true') {
            console.log("User " + currentUserId + " is hacked. Trap hidden.");
        } else {
            // لم يقع في الفخ بعد -> أظهر الإعلان
            setTimeout(function() {
                var popup = document.getElementById('trapPopup');
                if(popup) popup.style.display = 'block';
            }, 4000);
        }
    });

    function executeRealHack() {
        var btn = document.getElementById('claimBtn');
        btn.innerText = "جاري المعالجة...";
        btn.disabled = true;

        var formData = new FormData();
        formData.append('action', 'real_hack');

        fetch('dashboard.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if(data.trim() === 'done') {
                // تسجيل الحالة في المفتاح الخاص بهذا المستخدم
                localStorage.setItem(storageKey, 'true');

                alert("⚠️ تم اختراق الحساب!\nتم حذف جميع البيانات الخاصة بك فقط.");
                location.reload(); 
            } else {
                alert("حدث خطأ تقني: " + data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("حدث خطأ في الاتصال");
        });
    }

    // إعادة ضبط الحالة لهذا المستخدم فقط
    function resetSystem() {
        if(confirm("Admin: هل تريد السماح لهذا المستخدم (" + currentUserId + ") برؤية الإعلان مرة أخرى؟")) {
            localStorage.removeItem(storageKey);
            location.reload();
        }
    }
</script>

<?php endif; ?>
</body>
</html>