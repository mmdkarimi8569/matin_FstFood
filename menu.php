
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
    </style>
</head>
<body>
    
</body>
</html>
<?php
include ("./header.php");
$link = mysqli_connect("localhost", "root", "", "shop_db");
if (mysqli_connect_errno()) exit("خطایی رخ داده: " . mysqli_connect_error());

$type_filter = null;
if (isset($_GET['type_id']) && is_numeric($_GET['type_id'])) {
    $type_filter = intval($_GET['type_id']);
}

// استایل‌ها
?>
<style>
.menu-showcase { display: flex; flex-wrap: wrap; gap: 30px 24px; margin: 28px 0 40px 0; }
.type-page-title { font-size: 27px; color: #c48410; margin: 24px 0 15px 0; border-bottom: 2px solid #ffd195; padding-bottom: 7px; font-weight: bold;}
.type-card { background: #fff5e1; border:1px solid #ffd195; border-radius:12px; box-shadow:0 2px 12px #ffd67247; width:250px; min-height:320px; padding:14px 12px; text-align: center; }
.food-img-main { width:100%; height:140px; object-fit:cover; border-radius:11px; background:#ffeed4; }
.food-title { font-size:19px; color:#b27d16; font-weight:bold; margin:12px 0 4px 0;}
.food-price { font-size:15px; color:#d3881c; margin-bottom:7px;}
.food-info { font-size:14px; color:#575757; min-height:24px; margin-bottom:3px;}
</style>
<?php

if ($type_filter) {
    // فقط دسته و غذاهای انتخاب‌شده را نمایش بده
    $type_q = mysqli_prepare($link, "SELECT type_id, name_fa FROM food_type WHERE type_id=?");
    mysqli_stmt_bind_param($type_q, "i", $type_filter);
    mysqli_stmt_execute($type_q);
    mysqli_stmt_bind_result($type_q, $type_id, $type_name);
    if (mysqli_stmt_fetch($type_q)) {
        mysqli_stmt_close($type_q);
        $food_q = mysqli_query($link, "SELECT * FROM food WHERE type_id = $type_id");
        if ($food_q && mysqli_num_rows($food_q) > 0) {
            echo "<h2 class='type-page-title'>" . htmlspecialchars($type_name) . "</h2>";
            echo "<div class='menu-showcase'>";
            while ($row = mysqli_fetch_assoc($food_q)) {
                ?>
                    <a href="product.php?id=<?= $row['id'] ?>" style="text-decoration:none;">
                        <div class="type-card">
                            <img class="food-img-main" src="<?= !empty($row['pic']) ? htmlspecialchars($row['pic']) : "img/noimage.png" ?>" alt="<?= htmlspecialchars($row['kala_name']) ?>">
                            <div class="food-title"><?= htmlspecialchars($row['kala_name']) ?></div>
                            <div class="food-price"><?= number_format($row['kala_price']) ?> تومان</div>
                            <div class="food-info"><?= htmlspecialchars($row['info']) ?></div>
                        </div>
                    </a>
                <?php
            }
            echo "</div>";
        } else {
            // اگر غذایی برای این دسته وجود نداشت
            echo "<h2 class='type-page-title'>" . htmlspecialchars($type_name) . "</h2>";
            echo "<div style='color:#888; margin:22px 0 32px 0; text-align:center;'>غذایی برای این دسته موجود نیست.</div>";
        }
    } else {
        // اگر دسته پیدا نشد
        echo "<div style='color:#a00; margin:22px 0 32px 0; text-align:center;'>دسته مورد نظر یافت نشد.</div>";
        mysqli_stmt_close($type_q);
    }
} else {
    // همه دسته‌ها و غذاها را نمایش بده
    $type_q = mysqli_query($link, "SELECT type_id, name_fa FROM food_type");
    while ($type = mysqli_fetch_assoc($type_q)) {
        $type_id = intval($type['type_id']);
        $type_name = $type['name_fa'];

        $food_q = mysqli_query($link, "SELECT * FROM food WHERE type_id = $type_id");
        if ($food_q && mysqli_num_rows($food_q) > 0) {
            echo "<h2 class='type-page-title'>" . htmlspecialchars($type_name) . "</h2>";
            echo "<div class='menu-showcase'>";
            while ($row = mysqli_fetch_assoc($food_q)) {
                $pic = htmlspecialchars($row['pic']);
                $src = (strpos($pic, 'uploads/') === 0) ? $pic : 'uploads/' . $pic;
                if (!file_exists($src) || empty($pic)) $src = "img/noimage.png";
                echo "<a href='product.php?id=" . $row['id'] . "' style='text-decoration:none; color:inherit;'>";
                echo "<div class='type-card'>";
                $pic = !empty($row['pic']) ? htmlspecialchars($row['pic']) : "img/noimage.png";
                echo "<img class='food-img-main' src='" . $pic . "' width='100' alt='" . htmlspecialchars($row['kala_name']) . "'><br>";
                echo "<div class='food-title'>" . htmlspecialchars($row['kala_name']) . "</div>";
                echo "<div class='food-price'>" . number_format($row['kala_price']) . " تومان</div>";
                echo "<div class='food-info'>" . htmlspecialchars($row['info']) . "</div>";
                echo "</div>";
                echo "</a>";
            }
            echo "</div>";
        }
    }
}

mysqli_close($link);
include ("./footer.php");
?>