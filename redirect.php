<?php

header("Content-Type: text/html; charset=UTF-8");

// التحقق من وجود البيانات
if(!isset($_POST['user_type']) || $_POST['user_type']==""){
 echo "الرجاء اختيار نوع المستخدم";
 exit();
}

$full_name = $_POST["full_name"];
$user_type = $_POST["user_type"];

// التوجيه حسب النوع
if ($user_type == "Enfant") {
 header("Location: enfant_page.html");
 exit();
}

else if ($user_type == "Parent") {
 header("Location: parent_info.html");
 exit();
}

else if ($user_type == "Employe") {
 header("Location: employe_dashboard.html");
 exit();
}

else if ($user_type == "Directeur") {
 header("Location: indexadmin.html");
 exit();
}

else if ($user_type == "Enseignant") {
 header("Location: enseignant.html");
 exit();
}

else {
 echo "خطأ: يرجى اختيار نوع المستخدم";
}
?>