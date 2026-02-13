<?php
session_start();

header("Content-Type: text/html; charset=UTF-8");

$database = mysqli_connect("localhost","root","","keetaby_information_system");

$email = $_POST["email"];
$password = $_POST["password"];

/* التحقق من المدير في قاعدة البيانات */

$sql = "SELECT * FROM admins WHERE email='$email' AND password='$password'";

$result = mysqli_query($database,$sql);

if(mysqli_num_rows($result) > 0){

$_SESSION['admin'] = $email;

header("Location: admin_dashboard.php");
exit();
}else{

echo "لا يمكنك الدخول، أنت لست مديرًا";
exit();
}
?>
