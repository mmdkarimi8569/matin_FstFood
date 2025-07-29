<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
        font-family: 'Vazirmatn', Vazir, Tahoma, Arial, sans-serif; }
        .form-page-wrapper { min-height: 70vh; display: flex; align-items: center; justify-content: center; background: #fff7e6; }
        .form-card { background: #fff6e1; border: 1.5px solid #ffd99d; border-radius: 16px; padding: 34px 28px 26px 28px; width: 98%; max-width: 400px; box-shadow: 0 6px 24px #ffd6723c; font-family: 'Vazirmatn', Tahoma, sans-serif;}
        .form-title { color: #cf9921; font-size: 28px; text-align: center; margin-bottom: 26px; font-weight: bold; border-bottom: 1.5px solid #ffd287; padding-bottom: 10px;}
        .form-group { margin-bottom: 19px; }
        .form-label { display: block; margin-bottom: 5px; color: #b27d16; font-weight: 500; font-size: 15px;}
        .form-input { width: 100%; padding: 9px 11px; border: 1px solid #ffd195; border-radius: 7px; background: #fff; color: #8f6b13; font-size: 16px; outline: none; font-family: inherit;}
        .form-input:focus { border-color: #ffc13c; box-shadow: 0 0 0 1.5px #ffc13c55;}
        .form-button { display: block; width: 100%; padding: 11px 0; background: linear-gradient(90deg,#ffcc77 30%, #ffd195 100%); color:#a06106;border:none;border-radius:8px;font-size:18px;font-weight:bold;box-shadow:0 2px 9px #fee5ac4d;cursor:pointer;transition:background .16s;}
        .form-button:hover { background: linear-gradient(90deg,#ffd195 10%,#ffcc77 88%); color:#684604;}
        .form-note { color: #a88737; font-size: 14px; text-align: center; margin-top: 18px;}
        .form-error { color:#a7402a; background:#ffd8ce; border:1px solid #fac1b7; border-radius:6px; padding:10px 15px; margin-bottom:18px; font-size:14px; text-align:center;}
        .form-success { color: #11723c;background:#d3fde1;border:1px solid #abedcb;border-radius:6px;padding:10px 15px;margin-bottom:18px;font-size:14px;text-align:center;}

    </style>
</head>
<body>
    
</body>
</html><?php
include ("./header.php");
?>

<br>
<br>
<br>
<div class="form-page-wrapper">
  <form class="form-card" method="post" action="action_register.php">
    <div class="form-title">ثبت نام در فروشگاه</div>
    <?php if(isset($_GET['error'])) echo "<div class='form-error'>" . htmlspecialchars($_GET['error']) . "</div>"; ?>
    <div class="form-group">
      <label class="form-label">نام و نام خانوادگی</label>
      <input class="form-input" name="realname" required>
    </div>
    <div class="form-group">
      <label class="form-label">نام کاربری</label>
      <input class="form-input" name="username" required>
    </div>
    <div class="form-group">
      <label class="form-label">ایمیل</label>
      <input class="form-input" name="email" type="email" required>
    </div>
    <div class="form-group">
      <label class="form-label">رمز عبور</label>
      <input class="form-input" name="password" type="password" required>
    </div>
    <div class="form-group">
      <label class="form-label">تکرار رمز عبور</label>
      <input class="form-input" name="repassword" type="password" required>
    </div>
    <button class="form-button" type="submit">ثبت نام</button>
    <div class="form-note">
      حساب کاربری دارید؟ <a href="login.php" style="color:#c48410;">وارد شوید</a>
    </div>
  </form>
</div>
<br>
<br>
<br>




<?php
include ("./footer.php");
?>