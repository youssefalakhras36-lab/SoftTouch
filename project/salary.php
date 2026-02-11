<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user']['id'];

$conn = new mysqli("localhost","root","","walletdb");
if($conn->connect_error){ die("فشل الاتصال: " . $conn->connect_error); }

$message = "";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $salary = $_POST['salary'];
    $month = date("Y-m");

    $check = $conn->prepare("SELECT * FROM budgets WHERE user_id=? AND month_year=?");
    $check->bind_param("is", $user_id, $month);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows > 0){
        $message = "⚠ لديك ميزانية مُسجلة لهذا الشهر.";
    } else {
        $insert = $conn->prepare("INSERT INTO budgets(user_id, month_year, total_salary, remaining_salary) VALUES (?,?,?,?)");
        $insert->bind_param("isss", $user_id, $month, $salary, $salary);
        if($insert->execute()){
            $message = "✅ تم تسجيل ميزانية الشهر بنجاح!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة الميزانية الشهرية</title>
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

/* Dark Mode */
body.dark-mode{
 --bg:#111827;
 --glass:rgba(20,20,30,.88);
 --text:#f1f5f9;
 --muted:#94a3b8;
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
 font-size:32px;
 font-weight:800;
}

/* CONTAINER */
.container{
 max-width:460px;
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
 background:linear-gradient(135deg,var(--primary),var(--accent));
 display:flex;
 align-items:center;
 justify-content:center;
 font-size:42px;
 color:white;
 margin-bottom:25px;
}

/* FORM */
h2{
 margin:0 0 18px;
 font-size:22px;
}

input{
 width:85%;
 padding:14px;
 border-radius:14px;
 border:2px solid var(--primary);
 font-size:16px;
 text-align:center;
 outline:none;
 background:transparent;
 color:var(--text);
 transition:.3s;
}
input:focus{
 box-shadow:0 0 0 4px rgba(37,99,235,.25);
}

/* BUTTON */
button{
 margin-top:25px;
 background:linear-gradient(135deg,var(--primary),var(--accent));
 color:white;
 border:none;
 padding:14px 40px;
 border-radius:999px;
 font-size:15px;
 cursor:pointer;
 box-shadow:0 18px 40px rgba(37,99,235,.5);
 transition:.3s;
}
button:hover{
 transform:translateY(-3px);
}

/* MESSAGE */
.message{
 margin-top:20px;
 font-weight:700;
}

/* BACK BUTTONS */
.back-btn{
 display:inline-block;
 margin-top:20px;
 background:linear-gradient(135deg,var(--primary),var(--accent));
 color:white;
 padding:12px 30px;
 border-radius:999px;
 text-decoration:none;
 font-weight:700;
 transition:.3s;
 box-shadow:0 12px 30px rgba(37,99,235,.45);
}
.back-btn:hover{
 transform:translateY(-3px);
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
 <h1>💰 إضافة الميزانية الشهرية</h1>
</header>

<div class="container">

 <div class="icon">💼</div>

 <h2>أدخل الراتب الشهري</h2>

 <form method="post">
  <input type="number" name="salary" placeholder="الراتب الشهري (JOD)" required>
  <br>
  <button type="submit">حفظ الميزانية</button>
 </form>

 <?php if(!empty($message)): ?>
 <div class="message"><?= $message ?></div>
 <?php endif; ?>

 <a href="categories.php" class="back-btn">⬅ متابعة التصنيف</a><br><br>
 <a href="dashboard.php" class="back-btn">⬅ العودة للوحة التحكم</a>

</div>

<script>
if(localStorage.getItem('darkMode') === 'enabled'){
 document.body.classList.add('dark-mode');
}
</script>

<footer>© <?=date("Y")?> Smart Wallet</footer>

</body>
</html>
