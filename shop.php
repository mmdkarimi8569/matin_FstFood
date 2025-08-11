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
.no_cart-buy-btn {
    background: linear-gradient(90deg,rgb(255, 30, 0) 40%,rgb(255, 102, 0) 95%);
    color: rgb(206, 176, 172);
    border: none;
    border-radius: 8px;
    padding: 8px 25px;
    font-size: 16px;
    font-weight: bold;
    box-shadow: 0 2px 7px #fee5ac42;
    cursor: pointer;
    transition: background .13s;
}
.no_cart-buy-btn:hover { background: linear-gradient(90deg,rgb(226, 65, 44) 5%,rgb(226, 117, 44) 85%);}
.s_no_cart-buy-btn {
    background: linear-gradient(90deg,rgb(255, 30, 0) 40%,rgb(255, 102, 0) 95%);
    color: rgb(206, 176, 172);
    border: none;
    border-radius: 8px;
    padding-left: 8px 25px;
    font-size: 16px;
    font-weight: bold;
    box-shadow: 0 2px 7px #fee5ac42;
    cursor: pointer;
    transition: background .13s;
    right:8px; 
}
.s_no_cart-buy-btn:hover { background: linear-gradient(90deg,rgb(226, 65, 44) 5%,rgb(226, 117, 44) 85%);}
</style>
</head>
<body>
    <?php
?>
<div class="cart-container">
    <?php
    $total = 0;
    if (empty($_SESSION['cart'])) {
        echo '<div style="
            display:flex;
            align-items:center;
            justify-content:center;
            height:60vh;
            font-size:26px;
            color:#666;
        ">
        🛒 سبد خرید خالی است
        </div>';
        exit;
    }
    else
    
    foreach ($_SESSION['cart'] as $item) {
      $total += $item['price'] * $item['qty'];
    ?>
    <form action="remove_from_cart.php" method="post" style="display:inline;" class="remove-item">
    <div class="cart-item">
        <div class="cart-info">
            <?= htmlspecialchars($item['qty']) ?> عدد <?= $item['title'] ?><br>
            
        <button  data-id="<?= $item['id'] ?>" class="s_no_cart-buy-btn" type="submit" 
        >حذف</button>
            <span style="font-size:13.5px;color:#b08f3a;">
                <?= number_format($item['price']) ?> تومان
            </span>
        </div>
        <!-- <img src="uploads/<?= htmlspecialchars($item['pic']) ?>" class="cart-img" alt=""> -->
        <img src=<?= htmlspecialchars($item['pic']) ?> style="width:32px;height:32px;vertical-align:middle;border-radius:7px;">
    </div>
    </form>
    <?php }?>
    <div class="cart-footer-row">
        <div class="cart-total">جمع کل: <?= number_format($total) ?> تومان</div>
        <form action="reset.php" method="post" style="display:inline;">
        <button class="no_cart-buy-btn" type="submit">حذف</button>
        </form>
        <form action="buy.php" method="post" style="display:inline;">
        <button class="cart-buy-btn" type="submit">خرید</button>
        
        </form>
        
    </div>
</div>

<br>
<br>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.s_no_cart-buy-btn').forEach(btn => {
  btn.addEventListener('click', function(e){
    e.preventDefault();
    let id = this.dataset.id;
    fetch('remove_from_cart.php', {
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:'id=' + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(txt => {
      if (txt.trim() === "ok") {
        Swal.fire({
          toast:true,
          position:'bottom-end',
          icon:'success',
          title:'یک عدد کم شد',
          showConfirmButton:false,
          timer:1100
        }).then(()=> window.location.reload());
      } else {
        Swal.fire('خطا', txt, 'error');
        console.log("Server says: " + txt);
      }
    });
  });
});
</script>
<?
include ("./footer.php");
?>