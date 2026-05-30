<?php
//بجيب ملف الاتصال بقاعدة البيانات يعني بدل ما نكتب الاتصال بكل مرة , بنستعدي الملف الجاهز

include "db1.php";

// اذا المستخدم ضغط زر الحفظ ، نفذ الكود اللي جواته
if(isset($_POST['save'])){
// بياخد النص اللي المستخدم كتله داخل مربع الادخال  وبيحطه بمتغيؤ اسمه name
    $name = $_POST['name'];
// ضيف قيمة جديدة داخل جدول الفئات
    $sql = "INSERT INTO category(name)
    VALUES('$name')";
// تنفيذ امر داخل قاعدة بيانات , يعني بيتم الحفظ بشكل فعلي
    mysqli_query($conn,$sql);
// بعرض كلمة سبف بعد نجاح لبحفظ
    echo "saved";
}

?>

<form method="POST">

<input type="text" name="name" placeholder="category">

<br><br>

<button name="save">save</button>

</form>