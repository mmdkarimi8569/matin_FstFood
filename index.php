<?php
include ("./header.php");
$link=mysqli_connect("localhost","root","","shop_db");
if(mysqli_connect_errno())
exit("خطایی رخ داده" . mysqli_connect_error());

$types = [];
$result = $link->query("SELECT type_id, name_fa FROM food_type ORDER BY type_id");
while($row = $result->fetch_assoc()) {
    $types[] = $row;
}
?>
<head>
<link rel="stylesheet" href="./css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
        font-family: 'Vazirmatn', Vazir, Tahoma, Arial, sans-serif; }
        .index-showcase {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        gap: 30px;
        margin: 30px 0;
        }
        .type-card {
        background: #fff5e1;
        border: 1px solid #ffd195;
        border-radius: 15px;
        box-shadow: 0 2px 12px #ffd67247;
        width: 250px;
        min-height: 340px;
        padding: 20px 14px;
        transition: box-shadow 0.3s;
        text-align: center;
        position: relative;
        }
        .type-card:hover {
        box-shadow: 0 6px 32px #ffe0a145;
        }
        .food-img-main {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 12px;
        background: #ffeed4;
        }
        .type-title {
        font-size: 23px;
        color: #b27d16;
        font-weight: bold;
        margin: 14px 0 10px 0;
        letter-spacing: 1px;
        }
        .sample-food {
        font-size: 18px;
        color: #646464;
        margin-bottom: 5px;
        min-height: 25px;
        }
        .sample-price {
        font-size: 16px;
        color: #d3881c;
        font-family: 'Vazirmatn', Vazir, Tahoma;
        margin-bottom: 12px;
        }
        .go-menu-btn {
        padding: 8px 22px;
        background: #fabb4a;
        border: none;
        border-radius: 7px;
        color: #583a06;
        font-size: 17px;
        cursor: pointer;
        text-decoration: none;
        font-family: inherit;
        transition: background 0.25s;
        margin-top: 2px;
        display: inline-block;
}
.go-menu-btn:hover {
  background: #ffcc73;
}
    </style>
</head>
   <div class="index-showcase">
<?php
foreach ($types as $type) {
    // نمونه غذا از این دسته
    $stmt = $link->prepare("SELECT * FROM food WHERE type_id = ? ORDER BY type_id DESC LIMIT 1");
    $stmt->bind_param("i", $type['type_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($food = $res->fetch_assoc()) {
        // تصویر شبیه سازی
        $pic = htmlspecialchars($food['pic']);
        if (strpos($pic, 'uploads/') === 0) {
            $src = $pic;
        } else {
            $src = 'uploads/' . $pic;
        }
        if (!file_exists($src) || empty($pic)) {
            $src = 'img/noimage.png';
        }
        ?>
        <div class="type-card">
            <div class="type-title"><?=htmlspecialchars($type['name_fa'])?></div>
            <img src="<?=$src?>" class="food-img-main" alt="" loading="lazy"/>
            <div class="sample-food"><?=htmlspecialchars($food['kala_name'])?></div>
            <div class="sample-price"><?=number_format($food['kala_price'])?> تومان</div>
            <a href="menu.php?type_id=<?=$type['type_id']?>" class="go-menu-btn">مشاهده &raquo;</a>
        </div>
        <?php
    }
}
?>
</div>
<?php
include ("./footer.php");
?>
