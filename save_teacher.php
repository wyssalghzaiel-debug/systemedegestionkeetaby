<?php
$database = mysqli_connect("localhost","root","","keetaby_information_system");

if(!$database){
 echo "خطأ اتصال";
 exit();
}

$name = $_POST["full_name"];
$email = $_POST["email"];
$today = date("Y-m-d H:i:s");
$phone = $_POST["phone"];

$sql = "INSERT INTO teachers_info(full_name,email,created_at,phone)
VALUES('$name','$email','$today',$phone)";
if(mysqli_query($database,$sql)){
 header("Location: https://forms.gle/Lsu999LupU5oNwud7");
 exit();
}else{
 echo "خطأ في حفظ بيانات المعلم";
}
mysqli_close($database);
?>