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
session_unset();
session_destroy();

/*if (empty($_SESSION['cart'])) {
    die('سبد خرید خالی است');
}
// محاسبه مبلغ کل
$amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $amount += $item['qty'] * $item['price'];
}

// تبدیل مبلغ به تومان (اگر نیاز بود)
// $amount = $amount / 10;

$order_id = time(); // میتونه هرچیز یونیک دیگه هم باشه

//  اطلاعات مربوط به درگاه
$merchant_id = "XXXXXXXX-XXXX-XXXX-XXXX-XXXXXXXXXXXX"; // اینو از زرین‌پال بگیر

$data = [
    "merchant_id" => $merchant_id,
    "amount" => $amount,
    "callback_url" => "http://localhost/mmd/verify_payment.php?order_id=$order_id",
    "description" => "پرداخت شماره سفارش $order_id",
    "metadata" => [ "email" => "", "mobile" => "" ],
];

$ch = curl_init('https://api.zarinpal.com/pg/v4/payment/request.json');
curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v4');
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$result = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    die("خطا در ارتباط با درگاه: $err");
} else {
    $result = json_decode($result, true);
    if (isset($result["data"]["code"]) && $result["data"]["code"] == 100) {
        header("Location: https://www.zarinpal.com/pg/StartPay/" . $result["data"]["authority"]);
        exit;
    } else {
        die("خطا: ". ($result['errors']['message'] ?? 'خطای ناشناخته'));
    }
}

*/
?>


<script>
Swal.fire({
        position: 'center',
        icon: 'error',
        title: 'سبد خالی شد',
        showConfirmButton: false,
        timer: 1500
    }).then(() => {
    location.replace("menu.php")
});
</script>