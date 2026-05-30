<?php
//بجيب ملف الاتصال بقاعدة البيانات يعني بدل ما نكتب الاتصال بكل مرة , بنستعدي الملف الجاهز
include("db1.php");
// هان بينفذ امر ، بجيب كل البيانات من جدول الاخبار وبيخزنهم داخل متغير النتيجة
$result = mysqli_query($conn,"select * from news");
// لو كان في خطأ اوقف البرنامج ويعرض سبب الخطأ
if(!$result){
    die(mysqli_error($conn));
}

?>
// هان بينشئ جدول وبحدود
//صف اول
<table border="1">

<tr>
    <th>title</th>
    <th>details</th>
</tr>

<?php
// حلقة تكرار طالما في اخبار جيب الخبر وخزنه داخل صف

while($row = mysqli_fetch_assoc($result)){

?>

<tr>
    //  بعرض عنوان الخبر وبطبعه

<td><?php echo $row['title']; ?></td>
// بعرض تفاصيل الخبر وبطبعه

<td><?php echo $row['details']; ?></td>

</tr>

<?php
}
?>

</table>