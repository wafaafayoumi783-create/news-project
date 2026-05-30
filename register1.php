<?php
//بجيب ملف الاتصال بقاعدة البيانات يعني بدل ما نكتب الاتصال بكل مرة , بنستعدي الملف الجاهز
include "db1.php";
// اذا المستخدم ضغط زر الحفظ ، نفذ الكود اللي جواته
if(isset($_POST['add'])){
    // بياخد الاسم اللي المستخدم كتبه بالفورم ويحطه بمتغير اسمه name
    $name = $_POST['name'];
    // بياخد الايميل وبيحطه بمتغير
    $email = $_POST['email'];
    // بياخد كلمة السر وبيحطها بمتغير
    $password = $_POST['password'];
// امر انه يضيف البيانات داخل جدول ال المستخدمين يعني الاسم والايميب والباسورد
    $sql = "INSERT INTO users(name,email,password)
    VALUES('$name','$email','$password')";
// هان بينفذ الامر
    mysqli_query($conn,$sql);
// بيعرض الكلمة بعد نجاح الحفظ
    echo "done";
}

?>

<form method="POST">

<input type="text" name="name" placeholder="name">

<br><br>

<input type="email" name="email" placeholder="email">

<br><br>

<input type="password" name="password" placeholder="password">

<br><br>

<button name="add">save</button>

</form>