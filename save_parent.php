<?php
header("Content-Type: text/html; charset=UTF-8");

// الاتصال بقاعدة البيانات
$database = mysqli_connect("localhost", "root", "", "keetaby_information_system");

if (!$database) {
    die("خطأ في الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// التأكد من وصول البيانات من الفورم
if(isset($_POST['full_name']) && isset($_POST['email'])){

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $today = date("Y-m-d H:i:s");
    $phone = $_POST["phone"];
    // إدخال البيانات
    $sql = "INSERT INTO parents_info(full_name,email,created_at,phone)
            VALUES('$full_name','$email','$today','$phone')";

    if(mysqli_query($database,$sql)){
        // فتح نموذج التقييم بعد الحفظ
        header("Location: https://forms.gle/Lsu999LupU5oNwud7");
        exit();
    }else{
        echo "خطأ في حفظ البيانات: " . mysqli_error($database);
    }

}else{
    echo "لم يتم استلام البيانات من الصفحة";
}

mysqli_close($database);
?>