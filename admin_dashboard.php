<?php
$database = mysqli_connect("localhost","root","","keetaby_information_system");

if(!$database){
 die("خطأ في الاتصال بقاعدة البيانات");
}

// عدد المستخدمين
$employees = mysqli_num_rows(mysqli_query($database,"SELECT id FROM employees_activity"));
$parents   = mysqli_num_rows(mysqli_query($database,"SELECT id FROM parents_info"));
$teachers  = mysqli_num_rows(mysqli_query($database,"SELECT id FROM teachers_info"));
$students  = mysqli_num_rows(mysqli_query($database,"SELECT id FROM students_info"));

$total_users = $employees + $parents + $teachers + $students;

// تفادي القسمة على صفر
if($total_users > 0){
$employee_percent = ($employees / $total_users) * 100;
$parent_percent   = ($parents / $total_users) * 100;
$teacher_percent  = ($teachers / $total_users) * 100;
$student_percent  = ($students / $total_users) * 100;
}else{
$employee_percent = $parent_percent = $teacher_percent = $student_percent = 0;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="main_style.css">
<title>لوحة المدير</title>
</head>

<body>

<div class="dashboard-container">

<h2 class="dashboard-title">لوحة إدارة النظام</h2>


<div class="stats-cards">

<h2 class="section-title">إحصائيات المستخدمين</h2>

<div class="table-wrapper">
<table class="stats-table">
<tr>
<th>الفئة</th>
<th>العدد</th>
</tr>

<tr>
<td>الموظفون</td>
<td><?php echo $employees; ?></td>
</tr>

<tr>
<td>الأولياء</td>
<td><?php echo $parents; ?></td>
</tr>

<tr>
<td>المعلمون</td>
<td><?php echo $teachers; ?></td>
</tr>

<tr>
<td>الأطفال</td>
<td><?php echo $students; ?></td>
</tr>

</table>
</div>



<!-- نسب المستخدمين -->
<h2 class="section-title">نسب المستخدمين في النظام</h2>

<div class="table-wrapper">
<table class="stats-table">

<tr>
<th>الفئة</th>
<th>النسبة</th>
</tr>

<tr>
<td>الموظفون</td>
<td><?php echo round($employee_percent); ?>%</td>
</tr>

<tr>
<td>الأولياء</td>
<td><?php echo round($parent_percent); ?>%</td>
</tr>

<tr>
<td>المعلمون</td>
<td><?php echo round($teacher_percent); ?>%</td>
</tr>

<tr>
<td>الأطفال</td>
<td><?php echo round($student_percent); ?>%</td>
</tr>

</table>
</div>


<!-- جدول الموظفين -->
<h3 class="section-title">الموظفون</h3>
<div class="table-wrapper">
<table>
<tr>
<th>الاسم</th>
<th>البريد</th>
<th>الساعات</th>
<th>الراتب</th>
<th>التاريخ</th>
</tr>

<?php
$result = mysqli_query($database,"SELECT * FROM employees_activity ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['full_name']."</td>
<td>".$row['email_address']."</td>
<td>".$row['work_hours']."</td>
<td>".$row['daily_salary']."</td>
<td>".$row['created_at']."</td>
</tr>";
}
?>
</table>
</div>
<h3 class="section-title">الأولياء</h3>
<div class="table-wrapper">

<table>
<tr>
<th>الاسم</th>
<th>البريد</th>
<th>التاريخ</th>
<th>الهاتف</th>
</tr>

<?php
$res = mysqli_query($database,"SELECT * FROM parents_info ORDER BY id DESC");

while($r = mysqli_fetch_assoc($res)){
echo "<tr>
<td>".$r['full_name']."</td>
<td>".$r['email']."</td>
<td>".$r['created_at']."</td>
<td>".$r['phone']."</td>
</tr>";
}
?>

</table>
</div>

</div>

<h3 class="section-title">الأطفال</h3>
<div class="table-wrapper">

<table>
<tr>
<th>اسم الطفل</th>
<th>العمر</th>
<th>المستوى</th>
<th>التاريخ</th>
</tr>

<?php
$res = mysqli_query($database,"SELECT * FROM students_info ORDER BY id DESC");

while($r = mysqli_fetch_assoc($res)){
echo "<tr>
<td>".$r['student_name']."</td>
<td>".$r['age']."</td>
<td>".$r['student_level']."</td>
<td>".$r['created_at']."</td>
</tr>";
}
?>

</table>
</div>

<h3 class="section-title">المعلمون</h3>

<div class="table-wrapper">
<table>

<tr>
<th>الاسم</th>
<th>البريد</th>
<th>الهاتف</th>
<th>التاريخ</th>
</tr>

<?php

$res = mysqli_query($database,"SELECT * FROM teachers_info ORDER BY id DESC");

while($r = mysqli_fetch_assoc($res)){

echo "<tr>
<td>".$r['full_name']."</td>
<td>".$r['email']."</td>
<td>".$r['phone']."</td>
<td>".$r['created_at']."</td>
</tr>";

}

?>

</table>
</div>




</body>
</html>