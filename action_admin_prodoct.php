<?php
include ("./header.php");
if (isset($_FILES['picture']) && $_FILES['picture']['size'] > 0) {
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);  // اگر پوشه وجود نداشت ساخته می‌شود
    }
    $filename = time() . "_" . basename($_FILES["picture"]["name"]); // اسم یکتا
    $target_file = $upload_dir . $filename;
    if (move_uploaded_file($_FILES["picture"]["tmp_name"], $target_file)) {
        $pic = $target_file;
    } else {
        exit("خطا در آپلود عکس.");
    }
} else {
    exit("عکس انتخاب نشده است");
}

if (
    isset($_POST['kala_name']) && !empty($_POST['kala_name']) &&
    isset($_POST['kala_price']) && !empty($_POST['kala_price']) &&
    isset($_POST['info']) && !empty($_POST['info']) &&
    isset($_POST['type_id']) && !empty($_POST['type_id'])
)
{
$kala_name=$_POST['kala_name'];
$kala_price=$_POST['kala_price'];
$info=$_POST['info'];
$type_id=$_POST['type_id'];
}
else
exit ("برخی فیلدها هنوز مقداردهی نشده است");


$link=mysqli_connect("localhost","root","","shop_db");
if(mysqli_connect_errno())
exit("خطایی رخ داده" . mysqli_connect_error());

$query="INSERT INTO food(pic,kala_name,kala_price,info,type_id) VALUES
('$pic','$kala_name','$kala_price','$info','$type_id')";

if (mysqli_query($link, $query) === true) {
    echo(" کالا ثبت شد");
} else {
    echo("مشکلی رخ داده");
}
mysqli_close($link);
 ?>
<!DOCTYPE html>
<head></head>
<body>
<?php
echo("$pic");
echo("$kala_name");
echo("$kala_price");
echo("$info");
?>

</body>



<?php
include ("./footer.php");
?>