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
   .product-page {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    justify-content: space-between;
    background: #fff7e6; /* رنگ پس‌زمینه هماهنگ با سایت */
    border: 1.5px solid #ffd195;
    border-radius: 14px;
    padding: 24px;
    gap: 20px;
    max-width: 900px;
    margin: 40px auto;
    box-shadow: 0 4px 14px rgba(255, 191, 97, 0.15);
}

.product-image {
    flex: 0 0 200px;
    text-align: center;
}

.product-image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(255, 193, 60, 0.3);
    background: #ffeed4;
}

.product-details {
    flex: 1;
    padding: 0 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.product-title {
    font-size: 1.6rem;
    font-weight: bold;
    color: #b27d16;
    margin-bottom: 12px;
}

.product-info {
    font-size: 1rem;
    color: #575757;
    line-height: 1.6rem;
}

.product-buy {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
    margin-top: 20px;
}

.product-price {
    font-size: 1.4rem;
    font-weight: bold;
    color: #df8100;
}

.product-buy button {
    background: linear-gradient(90deg, #ffcc77, #ffd195);
    color: #a06106;
    padding: 8px 20px;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    box-shadow: 0 2px 9px rgba(255, 180, 24, 0.25);
    transition: background 0.2s;
}

.product-buy button:hover {
    background: linear-gradient(90deg, #ffd195, #ffcc77);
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

<div class="product-page">
  <div class="product-image">
    <img src="<?= $img ?>" class="product-img" alt="<?= htmlspecialchars($row['kala_name']); ?>">
    </div>
    <div class="product-title"><?= htmlspecialchars($row['kala_name']) ?></div>
    <div class="product-info">کد کالا: <?= htmlspecialchars($row['id']) ?></div>
    <div class="product-info"><?= nl2br(htmlspecialchars($row['info'])) ?></div>
    <div class="product-buy">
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