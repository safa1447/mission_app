<?php
require_once 'config/Database.php';
$id = $_GET['id'] ?? 0;
// استعلام لجلب بيانات سيارة واحدة
$stmt = $db->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$id]);
$v = $stmt->fetch();
?>
<div style="width: 100%; max-width: 600px; border: 2px solid #000; padding: 20px; margin: auto; direction: rtl; font-family: Arial;">
    <h2 style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px;">البطاقة التقنية للمركبة</h2>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr><td style="font-weight: bold; border: 1px solid #000; padding: 8px;">النوع والموديل:</td><td style="border: 1px solid #000; padding: 8px;"><?= $v['brand'] ?> <?= $v['model'] ?></td></tr>
        <tr><td style="font-weight: bold; border: 1px solid #000; padding: 8px;">رقم اللوحة:</td><td style="border: 1px solid #000; padding: 8px;"><?= $v['plate_number'] ?></td></tr>
        <tr><td style="font-weight: bold; border: 1px solid #000; padding: 8px;">نوع الوقود:</td><td style="border: 1px solid #000; padding: 8px;"><?= $v['fuel_type'] ?></td></tr>
    </table>
    <script>window.print();</script>
</div>