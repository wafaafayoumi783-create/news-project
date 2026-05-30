<?php
// استدعاء ملف الاتصال بقاعدة البيانات
include "db1.php";
// بيتأكد ائا المستخدم ضغط زر login
if(isset($_POST['login'])){
// بياخد الايميل اللي كتبه المستخدم
    $email = $_POST['email'];
//بياخد الباسورد اللي كتبه المستخدم
    $password = $_POST['password'];
// ينفد امر sql داخل قاعدة البيانات
$result = mysqli_query($conn,
// ابحث داخل جدول المستخدمين عن مستخدم الايميل تبعه يساوي الايميل المدخل ، واالباسورد تبعه يساوي الباسورد المدخل
    "select * from users where email='$email' and password='$password'");
// بيتاكد لو وجد تطابق  ، تحسب عدد الصفوف الناتججة ، 
// اذا العدد اكبر من صفر بعنب المستخدم موجود ف بالتالي يعرض ويلكم وولو ما كان في بيانات متطابقة بيعرض  رسالة خطا في البيانات
    if(mysqli_num_rows($result) > 0){

        echo "welcome";

    }else{

        echo "wrong data";
    }
}

?>

<form method="POST">

<input type="email" name="email" placeholder="email">

<br><br>

<input type="password" name="password" placeholder="password">

<br><br>

<button name="login">login</button>

</form>