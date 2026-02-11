<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$user = $_SESSION['user'];
$user_id = $user['id'];

$conn = new mysqli("localhost","root","","walletdb");
if($conn->connect_error){ die("فشل الاتصال: ".$conn->connect_error); }

// إحصائيات المستخدم
$stmt_stats = $conn->prepare("
    SELECT
        SUM(CASE WHEN type='سحب' THEN amount ELSE 0 END) AS total_expense,
        SUM(CASE WHEN type='إيداع' THEN amount ELSE 0 END) AS total_income,
        COUNT(*) AS total_tx,
        AVG(CASE WHEN type='سحب' THEN amount ELSE NULL END) AS avg_expense,
        MAX(amount) AS max_tx
    FROM transactions WHERE user_id=?
");
$stmt_stats->bind_param("i",$user_id);
$stmt_stats->execute();
$stats = $stmt_stats->get_result()->fetch_assoc();

// جميع المعاملات
$stmt_tx = $conn->prepare("SELECT date, type, amount, status FROM transactions WHERE user_id=? ORDER BY date DESC");
$stmt_tx->bind_param("i",$user_id);
$stmt_tx->execute();
$res_tx = $stmt_tx->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>التقارير والملخصات</title>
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

*{box-sizing:border-box}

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
 transition: background .3s;
}
body.dark-mode header{
 background:linear-gradient(135deg,#111827,#1e3a8a);
}
header h1{ margin:0; font-size:34px; font-weight:800; }
header p{opacity:.85;margin-top:10px}

/* NAV */
nav{
 background:var(--secondary);
 display:flex;
 justify-content:center;
 gap:5px;
 flex-wrap:wrap;
 transition: background .3s;
}
nav a{
 color:#cbd5f5;
 padding:14px 22px;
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
 max-width:1400px;
 margin:70px auto;
 transition: background .3s, color .3s;
}

/* CARDS */
.cards{
 display:grid;
 grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
 gap:28px;
 margin-bottom:60px;
}
.card{
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 padding:30px 24px;
 box-shadow:0 25px 60px rgba(0,0,0,.12);
 position:relative;
 text-align:center;
 transition: background .3s, color .3s;
}
.card::before{
 content:"";
 position:absolute;
 right:0;top:0;
 width:6px;height:100%;
 background:linear-gradient(to bottom,var(--primary),#60a5fa);
 border-radius:0 var(--radius) var(--radius) 0;
}
.card h3{ margin:0; font-size:14px; color:var(--muted); }
.card p{ margin-top:18px; font-size:28px; font-weight:800; color:var(--primary); }

/* PRINT BUTTON */
.print-btn{
 display:block;
 margin:0 auto 50px;
 padding:14px 40px;
 border-radius:999px;
 border:none;
 background:linear-gradient(135deg,var(--primary),#2563eb);
 color:white;
 font-size:15px;
 font-weight:700;
 cursor:pointer;
 transition:.3s, transform .3s;
 box-shadow:0 18px 40px rgba(37,99,235,.55);
}
.print-btn:hover{transform:translateY(-4px)}

/* TABLE */
table{
 width:100%;
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 overflow:hidden;
 box-shadow:0 25px 60px rgba(0,0,0,.12);
 transition: background .3s, color .3s;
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
.withdraw{color:var(--danger);font-weight:700}

/* PRINT MODE */
.print-user-info{display:none;font-weight:700;margin-bottom:20px}
@media print{
 body{background:white}
 nav,.print-btn{display:none}
 .print-user-info{display:block}
 table,.card{box-shadow:none}
}

/* FOOTER */
footer{
 margin-top:90px;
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
.bac{
 display:block;
 width:max-content;
 margin:60px auto 0;
 padding:14px 40px;
 background:var(--primary);
 color:white;
 text-decoration:none;
 border-radius:999px;
 font-weight:700;
}

/* DARK MODE BUTTON */
#darkModeToggle{
 display:block;
 margin:20px auto;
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

</style>
</head>
<body>

<header>
<h1>📊 التقارير والملخصات</h1>
<p>تحليل كامل لجميع معاملاتك المالية</p>
</header>

<nav>
<a href="dashboard.php">الرئيسية</a>
<a href="profile.php">الملف الشخصي</a>
<a href="transactions.php">المعاملات</a>
<a href="about.php">حول</a>
<a href="logout.php">تسجيل الخروج</a>

</nav>



<div class="container">

<div class="print-user-info">
اسم المستخدم: <?=htmlspecialchars($user['username'])?><br>
البريد الإلكتروني: <?=htmlspecialchars($user['email'])?>
</div>

<div class="cards">
<div class="card"><h3>إجمالي المصاريف</h3><p><?=number_format($stats['total_expense'],2)?> JOD</p></div>
<div class="card"><h3>إجمالي الإيرادات</h3><p><?=number_format($stats['total_income'],2)?> JOD</p></div>
<div class="card"><h3>أكبر عملية</h3><p><?=number_format($stats['max_tx'],2)?> JOD</p></div>
<div class="card"><h3>عدد العمليات</h3><p><?=$stats['total_tx']?></p></div>
<div class="card"><h3>متوسط المصاريف</h3><p><?=number_format($stats['avg_expense'],2)?> JOD</p></div>
</div>

<button class="print-btn" onclick="window.print()">🖨 طباعة التقرير</button>

<table>
<tr>
<th>التاريخ</th>
<th>النوع</th>
<th>المبلغ</th>
<th>الحالة</th>
</tr>

<?php if($res_tx->num_rows>0): ?>
<?php while($row=$res_tx->fetch_assoc()): ?>
<tr class="<?=($row['type']=='سحب')?'withdraw':''?>">
<td><?=date('d/m/Y H:i',strtotime($row['date']))?></td>
<td><?=$row['type']?></td>
<td><?=number_format($row['amount'],2)?> JOD</td>
<td><?=$row['status']?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="4" style="text-align:center;color:var(--muted)">لا توجد معاملات</td></tr>
<?php endif; ?>
</table>
<a href="dashboard.php" class="bac">⬅ العودة إلى الصفحة الرئيسية</a>
</div>

<footer>© <?=date("Y")?> Smart Wallet</footer>

<script>
// Dark Mode toggle
const toggleBtn = document.getElementById('darkModeToggle');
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
   toggleBtn.textContent = '🌙 غامق';
 }
});
</script>

</body>
</html>
