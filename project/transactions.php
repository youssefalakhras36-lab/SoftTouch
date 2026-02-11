<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$conn = new mysqli("localhost", "root", "", "walletdb");
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات");
}

$sql_tx = "SELECT date, type, amount, status FROM transactions WHERE user_id=? ORDER BY date DESC";
$stmt = $conn->prepare($sql_tx);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>جميع المعاملات</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">

<style>
:root{
 --primary:#2563eb;
 --secondary:#020617;
 --glass:rgba(255,255,255,.85);
 --text:#020617;
 --muted:#64748b;
 --danger:#dc2626;
 --bg:#f8fafc;
 --radius:20px;
}

/* DARK MODE */
body.dark-mode{
 --primary:#60a5fa;
 --secondary:#020617;
 --glass:rgba(15,23,42,.9);
 --text:#f1f5f9;
 --muted:#94a3b8;
 --bg:#0f172a;
 background:var(--bg);
 color:var(--text);
}

*{box-sizing:border-box}

body{
 margin:0;
 font-family:'Cairo',sans-serif;
 background:var(--bg);
 color:var(--text);
 transition:.3s;
}

/* HEADER */
header{
 background:linear-gradient(135deg,#020617,#1e40af);
 color:white;
 padding:55px 20px;
 text-align:center;
}
body.dark-mode header{
 background:linear-gradient(135deg,#020617,#1e3a8a);
}
header h1{margin:0;font-size:34px;font-weight:800}
header p{opacity:.85}

/* NAV */
nav{
 background:var(--secondary);
 display:flex;
 justify-content:center;
 gap:6px;
 flex-wrap:wrap;
 padding:8px;
}
nav a{
 color:#c7d2fe;
 padding:10px 18px;
 text-decoration:none;
 border-radius:8px;
 font-size:14px;
 transition:.3s;
}
nav a:hover{
 background:var(--primary);
 color:white;
}

/* DARK BUTTON */
#darkModeToggle{
 margin:25px auto;
 display:block;
 padding:10px 28px;
 border:none;
 border-radius:999px;
 background:var(--primary);
 color:white;
 font-weight:700;
 cursor:pointer;
}

/* CONTAINER */
.container{
 width:92%;
 max-width:1200px;
 margin:60px auto;
}

/* TABLE */
table{
 width:100%;
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 overflow:hidden;
 box-shadow:0 25px 60px rgba(0,0,0,.12);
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
 border-bottom:1px solid rgba(0,0,0,.08);
 color:var(--text);
}
body.dark-mode td{
 border-bottom:1px solid rgba(255,255,255,.08);
}
tr:hover{
 background:rgba(0,0,0,.04);
}
body.dark-mode tr:hover{
 background:rgba(255,255,255,.05);
}
.withdraw{
 color:var(--danger);
 font-weight:700;
}

/* BACK */
.back{
 display:block;
 margin:50px auto 0;
 width:max-content;
 padding:14px 40px;
 border-radius:999px;
 background:var(--primary);
 color:white;
 text-decoration:none;
 font-weight:700;
}

/* FOOTER */
footer{
 margin-top:80px;
 padding:25px;
 text-align:center;
 color:var(--muted);
 background:white;
}
body.dark-mode footer{
 background:#020617;
}

@media(max-width:768px){
 header h1{font-size:24px}
}
</style>
</head>

<body>

<header>
 <h1>🧾 جميع المعاملات</h1>
 <p>عرض كامل لجميع عمليات الإيداع والسحب</p>
</header>

<nav>
 <a href="dashboard.php">الرئيسية</a>
 <a href="profile.php">الملف الشخصي</a>
<a href="reports.php">التقارير</a>
<a href="about.php">حول</a>
 <a href="logout.php">خروج</a>

</nav>



<div class="container">
<table>
<tr>
 <th>التاريخ</th>
 <th>النوع</th>
 <th>المبلغ</th>
 <th>الحالة</th>
</tr>

<?php if($result->num_rows): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr class="<?=($row['type']=='سحب')?'withdraw':''?>">
 <td><?=htmlspecialchars($row['date'])?></td>
 <td><?=htmlspecialchars($row['type'])?></td>
 <td><?=number_format($row['amount'],2)?> JOD</td>
 <td><?=htmlspecialchars($row['status'])?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
 <td colspan="4" style="text-align:center;color:var(--muted)">
  لا توجد معاملات
 </td>
</tr>
<?php endif; ?>

</table>

<a href="dashboard.php" class="back">⬅ العودة إلى الصفحة الرئيسية</a>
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