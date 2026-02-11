<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>حول التطبيق</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap');

:root{
 --primary:#1d4ed8;
 --secondary:#020617;
 --glass:rgba(255,255,255,.85);
 --text:#020617;
 --muted:#64748b;
 --radius:20px;
 --bg:#f8fafc;
 --section-bg:#f7f9ff;
 --highlight-bg:#eaf3ff;
 --highlight-border:#1d4ed8;
 --btn-bg:linear-gradient(135deg,var(--primary),#2563eb);
 --btn-hover:#004a99;
}

body{
 margin:0;
 font-family:'Cairo',sans-serif;
 background:radial-gradient(circle at top right,#dbeafe,var(--bg));
 color:var(--text);
 transition: background .3s, color .3s;
}

/* DARK MODE */
body.dark-mode{
 --primary:#60a5fa;
 --secondary:#111827;
 --glass:rgba(20,20,30,.85);
 --text:#f1f5f9;
 --muted:#94a3b8;
 --bg:#111827;
 --section-bg:#1f2937;
 --highlight-bg:#1e40af33;
 --highlight-border:#60a5fa;
 --btn-bg:linear-gradient(135deg,#2563eb,#1e3a8a);
 --btn-hover:#2563eb;
 background:#111827;
 color:var(--text);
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
header h1{
 margin:0;
 font-size:34px;
 font-weight:800;
}
header p{
 margin-top:10px;
 opacity:.85;
}

/* NAV */
nav{
 background:var(--secondary);
 display:flex;
 justify-content:center;
 gap:5px;
 flex-wrap:wrap;
 margin-bottom:30px;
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

/* DARK MODE NAV */
body.dark-mode nav{
 background:#111827;
}

/* CONTAINER */
.container{
 width:92%;
 max-width:900px;
 margin:0 auto 50px;
 background:var(--glass);
 backdrop-filter:blur(12px);
 border-radius:var(--radius);
 padding:30px 25px;
 box-shadow:0 25px 60px rgba(0,0,0,.12);
 transition: background .3s, color .3s;
}

/* TITLES */
h2{
 text-align:center;
 color:var(--primary);
 font-size:28px;
 margin-bottom:25px;
 transition: color .3s;
}
h3{
 color:#2563eb;
 margin-bottom:12px;
 transition: color .3s;
}

/* SECTIONS */
.section{
 background:var(--section-bg);
 padding:20px;
 border-radius:var(--radius);
 margin-bottom:18px;
 border:1px solid #e5ecff;
 line-height:1.8;
 transition: background .3s, border-color .3s;
}

/* HIGHLIGHT BOX */
.highlight-box{
 background: var(--highlight-bg);
 padding: 18px;
 border-radius: var(--radius);
 border-left: 6px solid var(--highlight-border);
 margin-bottom: 18px;
 font-weight:700;
 transition: background .3s, border-color .3s;
}

/* LISTS */
ul{
 padding-left:25px;
 line-height:1.9;
}

/* BUTTON */
.back-btn{
 display:block;
 width: fit-content;
 margin: 30px auto 0;
 padding:14px 30px;
 background:var(--btn-bg);
 color:white;
 text-decoration:none;
 border-radius:999px;
 font-size:16px;
 font-weight:700;
 text-align:center;
 transition:.3s, transform .3s;
 box-shadow:0 12px 25px rgba(37,99,235,.5);
}
.back-btn:hover{
 background:var(--btn-hover);
 transform:translateY(-2px);
}

/* DARK MODE BUTTON */
#darkModeToggle{
 display:block;
 margin:15px auto;
 padding:12px 28px;
 background:var(--btn-bg);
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
 background:var(--btn-hover);
 transform:translateY(-2px);
}

/* LOGO */
.logo{
 text-align:center;
 margin-bottom:25px;
}
.logo img{
 width:95px;
 opacity:0.9;
}

@media(max-width:768px){
 header h1{font-size:24px}
 h2{font-size:22px}
 h3{font-size:18px}
 .back-btn, #darkModeToggle{font-size:15px;padding:12px 25px}
}
</style>
</head>

<body>

<header>
<h1>حول تطبيق مدير المصاريف الذكي</h1>
<p>تطبيق إدارة المصاريف الذكي لجميع معاملاتك المالية</p>
</header>

<nav>
<a href="dashboard.php">الرئيسية</a>
<a href="profile.php">الملف الشخصي</a>
<a href="transactions.php">المعاملات</a>
<a href="reports.php">التقارير</a>

<a href="logout.php">تسجيل الخروج</a>


</nav>



<div class="container">

<div class="highlight-box">
<strong>هذا التطبيق صُمم ليكون مساعدك الذكي في إدارة أموالك.</strong><br>
من متابعة الميزانية الشهرية إلى معرفة مصاريفك اليومية بكل دقة وسهولة.
</div>

<div class="section">
<h3>📌 مقدمة</h3>
<p>
تطبيق إدارة الميزانية يساعدك على التحكم بمصاريفك الشهرية، 
ويوفر لك لوحة شاملة لمعرفة أين يذهب مالك، وكيف تستطيع تحسين استهلاكك وتحقيق أهدافك المالية.
</p>
</div>

<div class="section">
<h3>✨ مميزات التطبيق</h3>
<ul>
<li>إضافة ميزانية شهرية وتتبع المتبقي منها بشكل مباشر.</li>
<li>إدارة فئات مصاريف متعددة بسهولة.</li>
<li>تتبع المصروف اليومي، الأسبوعي، والشهري.</li>
<li>عرض تقارير ورسوم بيانية مستقبلية.</li>
<li>واجهة بسيطة وسهلة الاستخدام متوافقة مع الجوال.</li>
<li>حفظ كل العمليات السابقة وإمكانية الرجوع إليها بأي وقت.</li>
</ul>
</div>

<div class="section">
<h3>❓ لماذا هذا التطبيق؟</h3>
<p>
لأن تنظيم مصاريفك هو أول خطوة للوصول إلى استقرار مالي.  
التطبيق يساعدك على رؤية مصاريفك بشكل واضح، وتقليل الهدر، وتحسين طريقة إدارتك للمال.
</p>
</div>

<div class="section">
<h3>🎯 رؤية مستقبلية</h3>
<ul>
<li>إضافة ذكاء اصطناعي لتحليل المصاريف واقتراح خطط توفير.</li>
<li>لوحة تحكم متقدمة بالإحصائيات.</li>
<li>تنبيهات عند تجاوز حد معين من المصاريف.</li>
<li>مزامنة سحابية وحفظ البيانات بشكل آمن.</li>
</ul>
</div>

<div class="section">
<h3>📞 تواصل معنا</h3>
<ul>
<li>📧 support@example.com</li>
<li>📱 0790000000</li>
<li>🌐 Facebook: /mywalletapp</li>
</ul>
</div>

<div class="section">
<h3>⚙ إصدار التطبيق</h3>
<p><strong>الإصدار الحالي:</strong> 1.0.6</p>
</div>

<a href="dashboard.php" class="back-btn">⬅ العودة إلى الصفحة الرئيسية</a>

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
   toggleBtn.textContent = '🌙 غامق';
 }
});
</script>

</body>
</html>
