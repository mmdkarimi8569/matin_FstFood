<?php

include ("./header.php");

?>
<!DOCTYPE html>
<html lang="fa">
<head>
  <meta charset="UTF-8">
  <title>فروشگاه</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
.cart-container {
    max-width: 430px;
    background: #fff6e1;
    margin: 35px auto 0;
    border-radius: 18px;
    box-shadow: 0 6px 32px #ffd67247;
    padding: 26px 18px 14px;
    font-family: 'Vazirmatn', Tahoma, sans-serif;
    border: 2px solid #ffd99d;
}
.cart-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border: 2.3px solid #86641f2b;
    border-radius: 13px;
    margin-bottom: 17px;
    padding: 12px 10px;
    background: #fffbe9;
}
.cart-info {
    flex: 1;
    text-align: left;
    color: #925c20;
    font-weight: 500;
    font-size: 16.5px;
    padding-left: 16px;
}
.cart-img {
    width: 58px;
    height: 58px;
    border-radius: 9px;
    object-fit: cover;
    border: 1.5px solid #ffe2a4;
    box-shadow: 0 2px 8px #ffe7bc81;
    background: #fff;
}
.cart-footer-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 22px;
    padding: 13px 2px 0 2px;
    border-top: 1.5px dashed #c6a46e7e;
}
.cart-total {
    color: #a66c0f;
    font-size: 18.5px;
    font-weight: bold;
}
.cart-buy-btn {
    background: linear-gradient(90deg,#ffcc77 40%,#ffd195 95%);
    color: #8b4b07;
    border: none;
    border-radius: 8px;
    padding: 8px 25px;
    font-size: 16px;
    font-weight: bold;
    box-shadow: 0 2px 7px #fee5ac42;
    cursor: pointer;
    transition: background .13s;
}
.cart-buy-btn:hover { background: linear-gradient(90deg,#ffd194 5%,#ffcc77 85%);}
</style>
</head>
<body>
    <?php
?>
<div class="cart-container">
    <?php
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
      $total += $item['price'] * $item['qty'];
    ?>
    <div class="cart-item">
        <div class="cart-info">
            <?= htmlspecialchars($item['title']) ?> × <?= $item['qty'] ?><br>
            <span style="font-size:13.5px;color:#b08f3a;">
                <?= number_format($item['price']) ?> تومان
            </span>
        </div>
        <!-- <img src="uploads/<?= htmlspecialchars($item['pic']) ?>" class="cart-img" alt=""> -->
        <img src=<?= htmlspecialchars($item['pic']) ?> style="width:32px;height:32px;vertical-align:middle;border-radius:7px;">
    </div>
    <?php }?>
    <div class="cart-footer-row">
        <div class="cart-total">جمع کل: <?= number_format($total) ?> تومان</div>
        <button class="cart-buy-btn">خرید</button>
    </div>
</div>
  <!-- اسکریپت SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- اسکریپت آژاکس خرید -->
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-add-to-cart').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        var id = this.getAttribute('data-id');
        var title = this.getAttribute('data-title');
        var price = this.getAttribute('data-price');
        var btnEl = this;
        btnEl.disabled = true;

        fetch('add_to_cart.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: 'product_id=' + encodeURIComponent(id) +
                '&product_title=' + encodeURIComponent(title) +
                '&product_price=' + encodeURIComponent(price)
        })
        .then(res => res.json())
        .then(data => {
          btnEl.disabled = false;
          if(data.success) {
            Swal.fire({
              toast: true,
              position: 'bottom-end',
              icon: 'success',
              title: 'کالا به سبد خرید اضافه شد!',
              showConfirmButton: false,
              timer: 1600,
              timerProgressBar: true
            });
            document.getElementById('cart-total-amount').textContent = data.total;
          } else {
            Swal.fire('خطا!', data.message || 'یک خطا رخ داد', 'error');
          }
        });
      });
    });
    
    // می‌تونی روی دکمه خرید پایینی کلیک خاص بذاری مثلا ارسال به پرداخت
    document.getElementById('cart-checkout').addEventListener('click',function(){
        alert('درگاه پرداخت پیاده‌سازی شود!');
    });
  });
  </script>
</body>
</html>
<?php
include ("./footer.php");
?>