<?php

$database = mysqli_connect("localhost","root","","keetaby_information_system");

if(!$database){
    echo "خطأ في الاتصال بقاعدة البيانات";
    exit();
}

/* استقبال البيانات من الفورم */
$name   = $_POST["student_name"];
$age    = $_POST["age"];
$level  = $_POST["level"];
$today = date("Y-m-d H:i:s");

/* إدخال البيانات في قاعدة البيانات */

$sql = "INSERT INTO students_info
(student_name, age, created_at,student_level)
VALUES
('$name','$age','$today','$level')";

if(mysqli_query($database,$sql)){

    header("Location: https://www.keetaby.com");
    exit();

}
else{
    echo "خطأ في حفظ بيانات الطفل";
}
?>