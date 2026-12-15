<?php
    Date_default_timezone_set("Asia/Bangkok");
    $shopname = " ITM coffee shop";
    $now = date("d/m/Y H:i");

    $freatures = 'อเมริกาโน่';
    $price = '60 บาท';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
</head>
<body>
    <h1> 
       เปิดดดกดด <?= $shopname ?>
    </h1>
    <p>Time Now ... <?= $now ?></p>
    <p>สินค้าแนะนำ : <?= $freatures ?> ราคา <?= $price ?>
</p>
</body>
</html>