<?php
// shop.php : โปรแกรม PHP แรกของรายวิชา ITM231
date_default_timezone_set('Asia/Bangkok');

$shopName    = 'ร้านกาแฟ ITM Coffee';
$studentName = 'ธวัลรัตน์';
$studentId   = '035';
$now         = date('d/m/Y H:i:s');
$featured    = 'ชาเขียว';
$price       = 45;
?>
<!DOCTYPE html>
<html lang="th">
<head><meta charset="UTF-8"><title>ร้านค้า</title></head>
<body>
  <h1>ยินดีต้อนรับสู่ <?= $shopName ?></h1>
  <p>ผู้พัฒนา: <?= $studentName ?> (<?= $studentId ?>)</p>
  <p>เวลาเซิร์ฟเวอร์: <?= $now ?></p>
  <p>สินค้าแนะนำ: <?= $featured ?> ราคา <?= $price ?> บาท</p>
</body>
</html>
