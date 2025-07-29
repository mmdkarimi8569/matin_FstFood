<?php
include("./header.php");
$link = mysqli_connect("localhost", "root", "", "shop_db");
if (mysqli_connect_errno())
    exit("خطایی رخ داده: " . mysqli_connect_error());

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    echo "محصول مورد نظر پیدا نشد.<br>";
    include("./footer.php");
    exit;
}

$query = "SELECT * FROM food WHERE id=$id";
$result = mysqli_query($link, $query);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $img = !empty($row['pic']) ? htmlspecialchars($row['pic']) : "img/noimage.png";
?>
<link rel="stylesheet" href="./css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
<style>
    body{
background: #fff7e6;

    }
.product-page-wrapper {
  min-height: 60vh; display: flex; align-items: center; justify-content: center; background: #fff7e6;
}
.product-card {
  background: #fff6e1; border: 1.5px solid #ffd99d; border-radius: 16px;
  padding: 28px 28px 24px 28px; width: 98%; max-width: 420px;
  box-shadow: 0 6px 24px #ffd6723c; font-family: 'Vazirmatn', Tahoma, sans-serif;
  text-align: center;
}
.product-img {
  width: 160px; border-radius: 14px; margin-bottom: 12px; border: 1px solid #ffe2a4;
  box-shadow: 0 2px 10px #ffeec488;
}
.product-title {
  color: #cf9921; font-size: 25px; font-weight: bold; margin-bottom: 12px;
}
.product-code {
  font-size: 15px; color: #ae890c; margin-bottom: 10px;
}
.product-desc {
  font-size: 15px; color: #6c5737; margin-bottom: 18px; line-height: 1.7;
}
.product-price-row {
  display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 24px;
}
.product-price {
  font-size: 22px; font-weight: bold; color: #986102; letter-spacing:1.2px; background: #fffbe4; padding: 6px 13px; border-radius: 8px;
}
.add-cart-btn {
  display: flex; align-items: center; gap:8px; padding: 8px 22px;
  background: linear-gradient(90deg,#ffcc77 30%, #ffd195 100%);
  color: #a06106; border: none; border-radius: 9px; font-size: 15.5px; font-weight: bold;
  box-shadow: 0 2px 9px #fee5ac4d; cursor: pointer; transition: background .15s;
}
.add-cart-btn:hover { background: linear-gradient(90deg,#ffd195 10%,#ffcc77 88%); color:#684604;}
.add-cart-btn svg { width: 21px; height: 21px; margin-left: 3px; fill: #ffb338;}
</style>
<br>
<br>
<br>

<div class="product-page-wrapper">
  <div class="product-card">
    <img src="<?= $img ?>" class="product-img" alt="<?= htmlspecialchars($row['kala_name']); ?>">
    <div class="product-title"><?= htmlspecialchars($row['kala_name']) ?></div>
    <div class="product-code">کد کالا: <?= htmlspecialchars($row['id']) ?></div>
    <div class="product-desc"><?= nl2br(htmlspecialchars($row['info'])) ?></div>
    <div class="product-price-row">
      <div class="product-price"><?= number_format($row['kala_price']) ?> <span style="font-size:13px">تومان</span></div>
      <form action="add_to_cart.php" method="post" style="display:inline;">
        <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
        <input type="hidden" name="product_title" value="<?= htmlspecialchars($row['kala_name']) ?>">
        <input type="hidden" name="product_price" value="<?= $row['kala_price'] ?>">
        <input type="hidden" name="product_pic" value="<?= htmlspecialchars($row['pic']) ?>">
        <button class="add-cart-btn" type="submit">
          <svg viewBox="0 0 24 24"><path d="M7 20c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.16 15h8.38c.74 0 1.37-.4 1.7-1.03l3.24-6.33A1 1 0 0 0 20.56 6H6.21l-.94-2H1v2h2l3.6 7.59-1.36 2.44c-.19.34-.24.75-.1 1.13.15.38.48.62.86.62H19v-2H7.42l.77-1.5zm2.15-2l-2.92-5.5h12.74l-2.76 5.5H9.31z"/></svg>
          افزودن به سبد خرید
        </button>
      </form>
    </div>
  </div>
</div>
<br>
<br>
<br>
<?php
} else {
    echo "محصول مورد نظر پیدا نشد.";
}
mysqli_close($link);
include("./footer.php");
?>