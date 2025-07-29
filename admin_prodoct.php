<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
        font-family: 'Vazirmatn', Vazir, Tahoma, Arial, sans-serif; }

            .form-page-wrapper { min-height: 70vh; display: flex; align-items: center; justify-content: center; background: #fff7e6;}
            .form-card { background: #fff6e1; border: 1.5px solid #ffd99d; border-radius: 16px; padding: 30px 28px 20px 28px; width: 98%; max-width: 430px; box-shadow: 0 6px 24px #ffd6723c; font-family: 'Vazirmatn', Tahoma, sans-serif;}
            .form-title { color: #cf9921; font-size: 27px; text-align: center; margin-bottom: 25px; font-weight: bold; border-bottom: 1.5px solid #ffd287; padding-bottom: 10px;}
            .form-group { margin-bottom: 18px;}
            .form-label { display: block; margin-bottom: 7px; color: #b27d16; font-weight: 500; font-size: 15px;}
            .form-input, .form-textarea {
            width: 100%; padding: 9px 11px; border: 1px solid #ffd195;
            border-radius: 7px;background: #fff; color: #8f6b13; font-size: 16px;
            outline: none; font-family: inherit;
            }
            .form-input[type="file"] { background: #fffdf6; border-style: dashed; border-color: #e0a63a;}
            .form-input:focus, .form-textarea:focus {border-color: #ffc13c;box-shadow:0 0 0 1.5px #ffc13c55;}
            .form-textarea { min-height: 60px;}
            .form-button { display: block; width: 100%; padding: 11px 0; background: linear-gradient(90deg,#ffcc77 30%, #ffd195 100%); color:#a06106;border:none;border-radius:8px;font-size:18px;font-weight:bold;box-shadow:0 2px 9px #fee5ac4d;cursor:pointer;transition:background .16s;}
            .form-button:hover { background: linear-gradient(90deg,#ffd195 10%,#ffcc77 88%); color:#684604;}
            .form-error { color:#a7402a; background:#ffd8ce; border:1px solid #fac1b7; border-radius:6px; padding:10px 15px; margin-bottom:18px; font-size:14px; text-align:center;}
            .form-success { color: #11723c;background:#d3fde1;border:1px solid #abedcb;border-radius:6px;padding:10px 15px;margin-bottom:18px;font-size:14px;text-align:center;}
            .label-style {
  display: block;
  margin-bottom: 8px;
  font-weight: bold;
  color: #FF7043;
  font-size: 1rem;
  letter-spacing: 0.5px;
}

.select-style {
  width: 100%;
  max-width: 350px;
  padding: 8px 14px;
  border: 1.5px solid #FFD180;
  border-radius: 8px;
  background: #fffdfa;
  font-size: 1rem;
  color: #444;
  outline: none;
  transition: border-color 0.2s;
  box-shadow: 0 1px 3px #00000005;
  margin-bottom: 18px;
}
.select-style:focus {
  border-color: #FFB300;
  box-shadow: 0 0 0 2px #ffecb3aa;
}
    </style>
</head>
<body>
    
</body>
</html><?php
include ("./header.php");
$link=mysqli_connect("localhost","root","","shop_db");
if(mysqli_connect_errno())
exit("خطایی رخ داده" . mysqli_connect_error());
$type_result = mysqli_query($link, "SELECT type_id, name_fa FROM food_type");
if(!$type_result) {
  die("خطا در اجرای کوئری: " . mysqli_error($conn));
}
?>
<br>
<br>
<br>
<div class="form-page-wrapper">
  <form class="form-card" method="post" action="action_admin_prodoct.php" enctype="multipart/form-data">
    <div class="form-title">افزودن کالای جدید</div>
    <?php if(isset($_GET['error'])) echo "<div class='form-error'>" . htmlspecialchars($_GET['error']) . "</div>"; ?>
    <?php if(isset($_GET['success'])) echo "<div class='form-success'>" . htmlspecialchars($_GET['success']) . "</div>"; ?>
    <div class="form-group">
      <label class="form-label">تصویر کالا</label>
      <input class="form-input" type="file" name="picture" accept="image/*" required>
    </div>
    <div class="form-group">
      <label class="form-label">نام کالا</label>
      <input class="form-input" name="kala_name" required>
    </div>
    <div class="form-group">
      <label class="form-label">قیمت کالا</label>
      <input class="form-input" name="kala_price" type="number" min="0" required>
    </div>
    <div class="form-group">
      <label class="form-label">توضیحات تکمیلی کالا</label>
      <textarea class="form-textarea" name="info" required></textarea>
    </div>
    <label for="type_id" class="label-style">دسته‌بندی (نوع):</label>
<select name="type_id" id="type_id" class="select-style" required>
    <option value="" disabled selected>انتخاب کنید...</option>
    <?php
    while($type_row = mysqli_fetch_assoc($type_result)) {
      echo '<option value="' . htmlspecialchars($type_row['type_id']) . '">' . htmlspecialchars($type_row['name_fa']) . '</option>';
    }
    
    ?>
    </select>
    <button class="form-button" type="submit">ثبت کالا</button>
  </form>
</div>

<br>
<br>
<br>





<?php
include ("./footer.php");
?>