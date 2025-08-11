<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    
</body>
</html>
<?php
session_start();
$id = (int)$_POST['product_id'];
$title = $_POST['product_title'];
$price = (int)$_POST['product_price'];
$pic = $_POST['product_pic'];
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        'id' => $id,
        'title' => $title,
        'price' => $price,
        'pic' => $pic,
        'qty' => 1
    ];
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}
?>
    <script>
         Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'کالا به سبد خرید اضافه شد!',
        showConfirmButton: false,
        timer: 1500
    }).then(() => {
    location.replace("menu.php")
});
  // document.addEventListener'DOMContentLoaded', function() 
  //   document.querySelectorAll('.btn-add-to-cart').forEach(function(btn) {
  //     btn.addEventListener('click', function(e) {
  //       e.preventDefault();
  //       var id = this.getAttribute('data-id');
  //       var title = this.getAttribute('data-title');
  //       var price = this.getAttribute('data-price');
  //       var btnEl = this;
  //       btnEl.disabled = true;

  //       fetch('add_to_cart.php', {
  //         method: 'POST',
  //         headers: {'Content-Type': 'application/x-www-form-urlencoded'},
  //         body: 'product_id=' + encodeURIComponent(id) +
  //               '&product_title=' + encodeURIComponent(title) +
  //               '&product_price=' + encodeURIComponent(price)
  //       })
  //       .then(res => res.json())
  //       .then(data => {
  //         btnEl.disabled = false;
  //         if(data.success) {
  //           Swal.fire({
  //             toast: true,
  //             position: 'bottom-end',
  //             icon: 'success',
  //             title: 'کالا به سبد خرید اضافه شد!',
  //             showConfirmButton: false,
  //             timer: 1600,
  //             timerProgressBar: true
  //           });
  //           document.getElementById('cart-total-amount').textContent = data.total;
  //         } else {
  //           Swal.fire('خطا!', data.message || 'یک خطا رخ داد', 'error');
  //         }
  //       });
  //     });
  //   });
</script>
<?php
exit;