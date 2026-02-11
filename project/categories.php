<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user']['id'];
$username = $_SESSION['user']['username'] ?? 'غير معروف';
$email = $_SESSION['user']['email'] ?? 'غير معروف';

$conn = new mysqli("localhost","root","","walletdb");
if($conn->connect_error){ die("فشل الاتصال: ".$conn->connect_error); }

$month = date("Y-m");
$budget = $conn->prepare("SELECT * FROM budgets WHERE user_id=? AND month_year=?");
$budget->bind_param("is",$user_id,$month);
$budget->execute();
$budget_res = $budget->get_result();
$budget_data = $budget_res->fetch_assoc();
if(!$budget_data){
    die("<h2 style='color:white;text-align:center;margin-top:50px;'>⚠ لم تقم بإضافة ميزانية لهذا الشهر.<br><a href='salary.php' style='color:yellow;'>إضافة ميزانية</a></h2>");
}

// عرض رسالة مرة واحدة بعد إعادة التوجيه
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// تصفير daily_spent تلقائيًا إذا تغيّر اليوم
$today = date("Y-m-d");
$check_date = $conn->prepare("SELECT MAX(transaction_date) AS last_date FROM category_transactions WHERE user_id=?");
$check_date->bind_param("i",$user_id);
$check_date->execute();
$check_res = $check_date->get_result();
$last = $check_res->fetch_assoc();
$last_date = $last['last_date'] ?? $today;

if($last_date != $today){
    $reset = $conn->prepare("UPDATE categories SET daily_spent=0 WHERE user_id=?");
    $reset->bind_param("i",$user_id);
    $reset->execute();
}

// إضافة فئة جديدة
if(isset($_POST['add_cat'])){
    $name = $_POST['cat_name'];
    $insert = $conn->prepare("INSERT INTO categories(user_id, category_name) VALUES(?,?)");
    $insert->bind_param("is",$user_id,$name);
    $insert->execute();

    $_SESSION['message'] = "✅ تمت إضافة الفئة بنجاح!";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// إضافة مصروف لفئة
if(isset($_POST['add_expense'])){
    $cat = $_POST['cat_select'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'] ?? null;

    $new_remaining = $budget_data['remaining_salary'] - $amount;
    if($new_remaining < 0){
        $_SESSION['message'] = "⚠ لا يوجد مبلغ كافٍ في الميزانية.";
    } else {
        $update = $conn->prepare("UPDATE budgets SET remaining_salary=? WHERE id=?");
        $update->bind_param("di",$new_remaining,$budget_data['id']);
        $update->execute();

        $update2 = $conn->prepare("
            UPDATE categories 
            SET spent_amount = spent_amount + ?, 
                daily_spent = daily_spent + ?
            WHERE user_id=? AND category_name=?
        ");
        $update2->bind_param("ddis",$amount,$amount,$user_id,$cat);
        $update2->execute();

        $log = $conn->prepare("
            INSERT INTO category_transactions(user_id, category_name, amount, transaction_date, description) 
            VALUES(?,?,?,?,?)
        ");
        $log->bind_param("isdss",$user_id,$cat,$amount,$today,$desc);
        $log->execute();

        $_SESSION['message'] = "✅ تمت إضافة المصروف بنجاح!";
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// جلب الفئات
$categories = $conn->prepare("SELECT * FROM categories WHERE user_id=?");
$categories->bind_param("i",$user_id);
$categories->execute();
$cat_res = $categories->get_result();
$categories_array = $cat_res->fetch_all(MYSQLI_ASSOC);

// مجموع مصروفات اليوم
$today_stmt = $conn->prepare("
    SELECT SUM(amount) AS total_today 
    FROM category_transactions 
    WHERE user_id=? AND transaction_date=?
");
$today_stmt->bind_param("is", $user_id, $today);
$today_stmt->execute();
$today_res = $today_stmt->get_result();
$today_data = $today_res->fetch_assoc();
$total_today = $today_data['total_today'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة الفئات</title>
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
 font-family:'Cairo',sans-serif;
 background:var(--bg);
 margin:0;
 color:var(--text);
}

/* Dark Mode */
body.dark-mode{
 --primary:#3b82f6;
 --accent:#2563eb;
 --bg:#111827;
 --glass:rgba(20,20,30,.85);
 --text:#f1f5f9;
 --muted:#94a3b8;
 background:var(--bg);
}

/* Header */
header{
 background:linear-gradient(135deg,#020617,#1e40af);
 color:white;
 padding:40px;
 text-align:center;
}

/* Container */
.container{
 max-width:1100px;
 margin:50px auto;
 background:var(--glass);
 backdrop-filter:blur(12px);
 padding:35px;
 border-radius:var(--radius);
 box-shadow:var(--shadow);
}

/* Boxes */
.box{
 background:var(--bg);
 padding:25px;
 border-radius:var(--radius);
 margin-bottom:30px;
}

h2,h3{color:var(--primary);margin-top:0}

input,select{
 width:100%;
 padding:12px;
 border-radius:10px;
 border:1px solid #cbd5f5;
 margin-bottom:12px;
 font-size:14px;
}

button{
 background:linear-gradient(135deg,var(--primary),var(--accent));
 color:white;
 border:none;
 padding:12px 30px;
 border-radius:999px;
 cursor:pointer;
 font-size:14px;
 box-shadow:0 15px 35px rgba(37,99,235,.5);
 transition:.3s;
}
button:hover{transform:translateY(-3px)}

table{
 width:100%;
 border-collapse:collapse;
 margin-top:25px;
 background:var(--glass);
 border-radius:var(--radius);
 overflow:hidden;
}

th{
 background:linear-gradient(135deg,#020617,#1e40af);
 color:white;
 padding:14px;
}

td{
 padding:14px;
 text-align:center;
 border-bottom:1px solid #e5e7eb;
}

tr:last-child td{border-bottom:none}

.message{
 text-align:center;
 font-weight:700;
 margin:15px 0;
 color:var(--primary);
}

.actions{
 text-align:center;
 margin-top:30px;
}

a.back-btn{
 text-decoration:none;
 color:white;
}


@media print {

    body * {
        visibility: hidden;   /* إخفاء كل الصفحة */
    }

    #printTable, 
    #printTable * {
        visibility: visible;  /* إظهار الجدول فقط */
    }

    #printTable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>

</style>
</head>

<body>

<header>
<h1>📂 إدارة فئات المصاريف</h1>
<p>تنظيم احترافي لمصاريفك</p>
</header>

<div class="container">

<h3>💰 المتبقي من الميزانية: <?= $budget_data['remaining_salary'] ?> JOD</h3>

<?php if($message): ?>
<p class="message"><?= $message ?></p>
<?php endif; ?>

<div class="box">
<h3>➕ إضافة فئة جديدة</h3>
<form method="post">
<input type="text" name="cat_name" placeholder="اسم الفئة" required>
<button name="add_cat">إضافة</button>
</form>
</div>

<div class="box">
<h3>➖ إضافة مصروف لفئة</h3>
<form method="post">
<select name="cat_select" required>
<?php foreach($categories_array as $c): ?>
<option><?= $c['category_name'] ?></option>
<?php endforeach; ?>
</select>
<input type="number" name="amount" placeholder="المبلغ" required>
<button name="add_expense">خصم</button>
</form>
</div>

<h3>📊 ملخص الفئات</h3>
<table id="printTable">
<tr>
<th>الفئة</th>
<th>المصروف الشهري</th>
<th>المصروف اليومي</th>
</tr>
<?php foreach($categories_array as $row): ?>
<tr>
<td><?= $row['category_name'] ?></td>
<td><?= $row['spent_amount'] ?> JOD</td>
<td><?= $row['daily_spent'] ?> JOD</td>
</tr>
<?php endforeach; ?>
</table>

<div class="actions">
<button onclick="window.print()">🖨 طباعة</button>
<a href="dashboard.php" class="back-btn">

<button>⬅ العودة إلى الصفحة الرئيسية</button>
</a>
</div>

</div>

<script>
if(localStorage.getItem('darkMode')==='enabled'){
 document.body.classList.add('dark-mode');
}
</script>

</body>
</html>