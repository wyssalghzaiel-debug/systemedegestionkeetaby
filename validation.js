function validateMainForm(){
  var namee=document.getElementById("full_Name").value;
  var type=document.getElementById("user_Type").value;

  if(namee==""){
    alert("يرجى إدخال الاسم الكامل");
    return false;
  }

  if(type==""){
    alert("يرجى اختيار نوع المستخدم");
    return false;
  }
  return true;
}
function validateParentForm(){

  var name = document.getElementById("name").value;
  var email = document.getElementById("email").value;
  var tel = document.getElementById("tel").value;


  if(name == ""){
    alert("يرجى إدخال الاسم الكامل");
    return false;
  }

  if(email == ""){
    alert("يرجى إدخال البريد الإلكتروني");
    return false;
  }
  if(tel==""){
      alert("يرجى إدخال  رقم الهاتف");
    return false;
  }

  return true;
}

// التحقق من نموذج الموظف
function validateEmployeeForm(){

  var name = document.getElementById("employeeName").value;
  var email = document.getElementById("employeeEmail").value;
  var start = document.getElementById("startTime").value;
  var end = document.getElementById("endTime").value;
  var price = document.getElementById("price_hour").value;

  if(name == ""){
    alert("يرجى إدخال الاسم");
    return false;
  }

  if(email == ""){
    alert("يرجى إدخال البريد الإلكتروني");
    return false;
  }

  if(start == ""){
    alert("يرجى إدخال وقت بداية العمل");
    return false;
  }

  if(end == ""){
    alert("يرجى إدخال وقت نهاية العمل");
    return false;
  }

  if(price == ""){
    alert("يرجى إدخال سعر الساعة");
    return false;
  }

  if(end <= start){
    alert("وقت النهاية يجب أن يكون بعد وقت البداية");
    return false;
  }

  return true;
}
function validateTeacherForm(){

  var name = document.getElementById("teacherName").value;
  var email = document.getElementById("teacherEmail").value;
  var phone = document.getElementById("teacherPhone").value;
  if(name == ""){
    alert("يرجى إدخال اسم المعلّم");
    return false;
  }

  if(email == ""){
    alert("يرجى إدخال البريد الإلكتروني");
    return false;
  }
if(phone==""){
    alert("يرجى إدخال  رقم الهاتف");
    return false;
}
  return true;
}
function validateChildForm(){

  var name = document.getElementById("student_name").value;
  var age = document.getElementById("age").value;
  var level = document.getElementById("level").value;


  if(name == ""){
    alert("يرجى إدخال اسم الطفل");
    return false;
  }
 if(age == "" || age < 4 || age > 13){
  alert("العمر يجب أن يكون بين 4 و 13 سنة");
  return false;
 }
 if(level == ""){
  alert("الرجاء اختيار المستوى");
  return false;
 }

 return true;
}
function validateLogin(){

 let name = document.getElementById("namead").value;
 let email = document.getElementById("emailad").value;
 let password = document.getElementById("pwa").value;

 if(name == ""){
   alert("الرجاء إدخال الاسم");
   return false;
 }

 if(email == ""){
   alert("الرجاء إدخال البريد الإلكتروني");
   return false;
 }

 if(password == ""){
   alert("الرجاء إدخال كلمة المرور");
   return false;
 }

 return true;
}