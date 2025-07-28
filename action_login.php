<?php
include ("./header.php");

if (
    isset($_POST['username']) && !empty($_POST['username']) &&
    isset($_POST['password']) && !empty($_POST['password']) 
    
  
    
)
{

$username=$_POST['username'];
$password=$_POST['password'];


}
else
exit ("برخی فیلدها هنوز مقداردهی نشده است");

$link=mysqli_connect("localhost","root","","shop_db");
if(mysqli_connect_errno())
exit("خطایی رخ داده" . mysqli_connect_error());
$query="SELECT * FROM users WHERE username='$username' AND password='$password'";
$result=mysqli_query($link,$query);

$row=mysqli_fetch_array($result);

if($row)
{
    $_SESSION['state_login']=true;
    $_SESSION['realname']=$row['realname'];
    ?>
    <script type="text/javascript">
    location.replace("index.php");
    </script>
    <?php
}
if($row["type"] == 0)
{
 $_SESSION["user_type"]= "public";
}
if($username=="matin"&& $password=="matin tintin")
{
 $row["type"] = 1;
 $_SESSION["user_type"] = "admin";

}
else
{
    echo("کاربری عضو نشده است");
}
mysqli_close($link);
?>




<?php
include ("./footer.php");
?>