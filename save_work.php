<?php
session_start();
header("Content-Type: text/html; charset=UTF-8");

// الاتصال بقاعدة البيانات
$database = mysqli_connect("localhost", "root", "", "keetaby_information_system");

if (!$database) {
  echo "خطأ في الاتصال بقاعدة البيانات";
  exit();
}

// استرجاع البيانات
$full_name = $_POST["full_name"];
$email_address = $_POST["email_address"];
$start_time = $_POST["start_time"];
$end_time = $_POST["end_time"];
$price_hour = $_POST["price_hour"];
 
$start = strtotime($start_time);
$end = strtotime($end_time);


// حساب عدد الساعات
$work_hours = ($end - $start) / 3600;
$work_hours = floor($work_hours);
// نحي ساعة فطور
$work_hours = $work_hours - 1;

// إذا خرجت سلبية
if($work_hours < 0){
 $work_hours = 0;
}

// حساب الراتب
$daily_salary = $work_hours * $price_hour;
$_SESSION['work_hours'] = $work_hours;
$_SESSION['daily_salary'] = $daily_salary;
// تاريخ اليوم
$today = date("Y-m-d");

// منع الإدخال مرتين في نفس اليوم
$check = mysqli_query($database,
"SELECT * FROM employees_activity
 
WHERE email_address='$email_address' 
AND DATE(created_at)='$today'");

if(mysqli_num_rows($check) > 0){
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="main_style.css">
<title>تنبيه</title>
</head>

<body>

<div class="container">

<h2>تنبيه</h2>

<p>لقد قمت بتسجيل ساعات العمل اليوم مسبقاً</p>

<a href="employe_dashboard.html">العودة</a>

</div>

</body>
</html>
<?php
exit();
}

// إدخال البيانات في الجدول
$sql = "INSERT INTO employees_activity

(full_name, email_address, user_type, start_time, end_time, work_hours, daily_salary, created_at)
VALUES
('$full_name','$email_address','Employe','$start_time','$end_time','$work_hours','$daily_salary',NOW())";

if(mysqli_query($database,$sql)){

$_SESSION['work_hours'] = $work_hours;
$_SESSION['daily_salary'] = $daily_salary;
} 


mysqli_close($database);
?>