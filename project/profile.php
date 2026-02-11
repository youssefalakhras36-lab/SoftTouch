<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

$conn = new mysqli("localhost", "root", "", "walletdb");
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$sql_user = "SELECT username, email, balance FROM users WHERE id=?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user_data = $stmt_user->get_result()->fetch_assoc();

$username = $user_data['username'];
$email = $user_data['email'];
$balance = $user_data['balance'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الملف الشخصي</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">

<style>
:root{
 --primary:#1d4ed8;
 --accent:#2563eb;
 --bg:#f1f5f9;
 --glass:rgba(255,255,255,.85);
 --text:#020617;
 --muted:#64748b;
 --radius:20px;
 --shadow:0 25px 60px rgba(0,0,0,.12);
}

body{
 margin:0;
 font-family:'Cairo',sans-serif;
 background:var(--bg);
 color:var(--text);
 transition:.3s;
}

/* ===== DARK MODE ===== */
body.dark-mode{
 --bg:#111827;
 --glass:rgba(20,20,30,.88);
 --text:#f1f5f9;
 --muted:#94a3b8;
 background:var(--bg);
}

body.dark-mode header{
 background:linear-gradient(135deg,#111827,#1e3a8a);
}

body.dark-mode nav{
 background:#111827;
}

body.dark-mode footer{
 background:#020617;
}

/* ===== HEADER ===== */
header{
 background:linear-gradient(135deg,#020617,#1e40af);
 color:white;
 padding:55px 20px;
 text-align:center;
}
header h1{
 margin:0;
 font-size:34px;
 font-weight:800;
}
header p{
 opacity:.85;
}

/* ===== NAV ===== */
nav{
 background:#020617;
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
nav button{
 background:var(--primary);
 color:white;
 border:none;
 padding:6px 14px;
 border-radius:8px;
 cursor:pointer;
 font-size:13px;
}

/* ===== CONTAINER ===== */
.container{
 width:92%;
 max-width:1100px;
 margin:70px auto;
}

/* ===== PROFILE CARD ===== */
.profile-card{
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 box-shadow:var(--shadow);
 padding:40px 30px;
 text-align:center;
 margin-bottom:60px;
}
.avatar{
 width:120px;
 height:120px;
 margin:auto;
 border-radius:50%;
 background:linear-gradient(135deg,var(--primary),var(--accent));
 display:flex;
 align-items:center;
 justify-content:center;
 font-size:48px;
 color:white;
 margin-bottom:20px;
}
.profile-card h2{
 margin:0;
 font-size:26px;
}
.profile-card p{
 margin-top:8px;
 color:var(--muted);
}

/* ===== INFO CARDS ===== */
.cards{
 display:grid;
 grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
 gap:26px;
}
.card{
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 padding:30px 20px;
 box-shadow:var(--shadow);
 text-align:center;
 position:relative;
}
.card::before{
 content:"";
 position:absolute;
 top:0;right:0;
 width:6px;height:100%;
 background:linear-gradient(var(--primary),var(--accent));
 border-radius:0 var(--radius) var(--radius) 0;
}
.card h3{
 margin:0;
 font-size:14px;
 color:var(--muted);
}
.card p{
 margin-top:15px;
 font-size:22px;
 font-weight:800;
 color:var(--primary);
}

/* ===== BACK ===== */
.back{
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

/* ===== FOOTER ===== */
footer{
 margin-top:80px;
 padding:25px;
 text-align:center;
 color:var(--muted);
 background:white;
}

@media(max-width:768px){
 header h1{font-size:24px}
}
</style>
</head>

<body>

<header>
 <h1>👤 الملف الشخصي</h1>
 <p>إدارة وعرض معلومات حسابك</p>
</header>

<nav>
 <a href="dashboard.php">الرئيسية</a>
 <a href="transactions.php">المعاملات</a>
 <a href="reports.php">التقارير</a>
<a href="about.php">حول</a>
 <a href="settings.php">تغير كلمة المرور</a>
 <a href="logout.php">خروج</a>

</nav>

<div class="container">

<div class="profile-card">
 <div class="avatar">👤</div>
 <h2><?=htmlspecialchars($username)?></h2>
 <p><?=htmlspecialchars($email)?></p>
</div>

<div class="cards">
 <div class="card">
  <h3>اسم المستخدم</h3>
  <p><?=htmlspecialchars($username)?></p>
 </div>
 <div class="card">
  <h3>البريد الإلكتروني</h3>
  <p><?=htmlspecialchars($email)?></p>
 </div>
 <div class="card">
  <h3>الرصيد الحالي</h3>
  <p><?=number_format($balance,2)?> JOD</p>
 </div>
</div>

<a href="dashboard.php" class="back">⬅ العودة إلى لوحة التحكم</a>

</div>

<footer>© <?=date("Y")?> Smart Wallet</footer>

<script>
const btn=document.getElementById('darkModeToggle');
if(localStorage.getItem('darkMode')==='enabled'){
 document.body.classList.add('dark-mode');
}
btn.onclick=()=>{
 document.body.classList.toggle('dark-mode');
 localStorage.setItem(
  'darkMode',
  document.body.classList.contains('dark-mode')?'enabled':'disabled'
 );
};
</script>

</body>
</html>
