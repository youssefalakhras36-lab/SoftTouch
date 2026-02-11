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

// جلب الرصيد الحالي
$sql_user = "SELECT balance FROM users WHERE id=?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$user_data = $res_user->fetch_assoc();
$balance = $user_data['balance'];

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount']);
    if ($amount > 0 && $amount <= $balance) {
        $conn->query("UPDATE users SET balance = balance - $amount WHERE id = $user_id");
        $conn->query("INSERT INTO transactions (user_id, date, type, amount, status)
                      VALUES ($user_id, NOW(), 'سحب', $amount, 'مكتمل')");
        $message = "تم سحب " . number_format($amount,2) . " JOD بنجاح";
        $success = true;
    } else {
        $message = ($amount > $balance) ? "الرصيد غير كافٍ" : "الرجاء إدخال مبلغ صالح";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>سحب الأموال</title>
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
 --danger:#dc2626;
 --radius:22px;
 --shadow:0 25px 60px rgba(0,0,0,.12);
}

body{
 margin:0;
 font-family:'Cairo',sans-serif;
 background:var(--bg);
 color:var(--text);
 transition:.3s;
}

/* DARK MODE */
body.dark-mode{
 --bg:#111827;
 --glass:rgba(20,20,30,.88);
 --text:#f1f5f9;
 --muted:#94a3b8;
 --danger:#f87171;
 background:var(--bg);
}

/* HEADER */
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

/* CONTAINER */
.container{
 max-width:480px;
 margin:90px auto;
 background:var(--glass);
 backdrop-filter:blur(12px);
 padding:45px 35px;
 border-radius:var(--radius);
 box-shadow:var(--shadow);
 text-align:center;
}

/* ICON */
.icon{
 width:110px;
 height:110px;
 margin:auto;
 border-radius:50%;
 background:linear-gradient(135deg,var(--danger),#fb7185);
 display:flex;
 align-items:center;
 justify-content:center;
 font-size:42px;
 color:white;
 margin-bottom:25px;
}

/* FORM */
h2{
 margin:0 0 12px;
 font-size:22px;
}
.balance{
 color:var(--muted);
 margin-bottom:25px;
 font-weight:600;
}

input[type="number"]{
 width:85%;
 padding:14px;
 border-radius:14px;
 border:2px solid var(--danger);
 font-size:16px;
 text-align:center;
 outline:none;
 transition:.3s;
 background:transparent;
 color:var(--text);
}
input[type="number"]:focus{
 box-shadow:0 0 0 4px rgba(220,38,38,.25);
}

button{
 margin-top:25px;
 background:linear-gradient(135deg,var(--danger),#fb7185);
 color:white;
 border:none;
 padding:14px 40px;
 border-radius:999px;
 font-size:15px;
 cursor:pointer;
 box-shadow:0 18px 40px rgba(220,38,38,.5);
 transition:.3s;
}
button:hover{
 transform:translateY(-3px);
}

/* MESSAGE */
.message{
 margin-top:18px;
 font-weight:700;
 color:var(--danger);
}

/* BACK */
a.back{
 display:inline-block;
 margin-top:30px;
 text-decoration:none;
 color:var(--primary);
 font-weight:700;
}

/* MODAL */
.modal{
 position:fixed;
 inset:0;
 background:rgba(0,0,0,.6);
 display:flex;
 align-items:center;
 justify-content:center;
 z-index:999;
}
.modal-content{
 background:var(--glass);
 backdrop-filter:blur(12px);
 padding:40px;
 border-radius:var(--radius);
 box-shadow:var(--shadow);
 text-align:center;
 max-width:380px;
}
.modal-content h3{
 margin:0 0 15px;
 font-size:22px;
}
.modal-content button{
 margin-top:20px;
 background:linear-gradient(135deg,var(--primary),var(--accent));
 box-shadow:0 15px 40px rgba(37,99,235,.6);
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

@media(max-width:600px){
 header h1{font-size:24px}
}
</style>
</head>

<body>

<header>
 <h1>💸 سحب الأموال</h1>
</header>

<div class="container">

 <div class="icon">⬇️</div>

 <h2>أدخل مبلغ السحب</h2>
 <div class="balance">رصيدك الحالي: <?=number_format($balance,2)?> JOD</div>

 <form method="POST">
  <input type="number" name="amount" placeholder="المبلغ (JOD)" step="0.01" required>
  <br>
  <button type="submit">تأكيد السحب</button>
 </form>

 <?php if (!empty($message)): ?>
  <div class="message"><?= htmlspecialchars($message); ?></div>
 <?php endif; ?>

 <a href="dashboard.php" class="back">⬅ العودة إلى لوحة التحكم</a>

</div>

<?php if ($success): ?>
<div class="modal">
 <div class="modal-content">
  <h3>تمت العملية بنجاح ✅</h3>
  <p><?= htmlspecialchars($message); ?></p>
  <button onclick="this.closest('.modal').style.display='none'">حسناً</button>
 </div>
</div>
<?php endif; ?>

<script>
if(localStorage.getItem('darkMode') === 'enabled'){
 document.body.classList.add('dark-mode');
}
</script>

<footer>© <?=date("Y")?> Smart Wallet</footer>

</body>
</html>
