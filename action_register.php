<?php
include ("./header.php");

if (isset($_POST['realname']) && !empty($_POST['realname']) &&
    isset($_POST['username']) && !empty($_POST['username']) &&
    isset($_POST['password']) && !empty($_POST['password']) &&
    isset($_POST['repassword']) && !empty($_POST['repassword']) &&
    isset($_POST['email']) && !empty($_POST['email'])
    
)
{
$realname=$_POST['realname'];
$username=$_POST['username'];
$password=$_POST['password'];
$repassword=$_POST['repassword'];
$email=$_POST['email'];
}
else
exit ("برخی فیلدها هنوز مقداردهی نشده است");



if (filter_var($email,FILTER_VALIDATE_EMAIL) === false)
exit("پست الکترونیکی وارد شده صحیح نیست");
$link=mysqli_connect("localhost","root","","shop_db");
if(mysqli_connect_errno())
exit("خطایی رخ داده" . mysqli_connect_error());
$query="INSERT INTO users(username,password,type) VALUES ('$username','$password','0')";
if(mysqli_query($link,$query) === true){
echo("گرامی عضویت شما با نام کاربری :". "$username" ."با پسورد" ."$password". "خوش امدید");
}
else
{
echo("عضویت شما در فروشگاه انجام نشد");
}
mysqli_close($link);
 ?>




<?php
include ("./footer.php");
?>