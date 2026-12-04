<?php
session_start();
include("config.php");

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super_user') {
    header("Location: login.php");
    exit();
}

// ส่งออกรายงาน Excel (.csv รองรับภาษาไทย UTF-8 BOM)
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=eco_biz_report.csv');
    $out = fopen('php://output', 'w');
    fputs($out, "\xEF\xBB\xBF");
    fputcsv($out, ['วันที่', 'ลูกค้า', 'ประเภทขยะ', 'จำนวน', 'หน่วย', 'แต้มลูกค้า', 'มูลค่าร้าน (บาท)']);

    $rows = $conn->query("SELECT r.date, u.fullname, i.title, r.amount, i.unit, r.eco_total, r.biz_total FROM records r JOIN users u ON r.user_id = u.id JOIN items i ON r.item_id = i.id WHERE r.status = 'approved' ORDER BY r.id DESC")->fetchAll();
    foreach ($rows as $row) {
        fputcsv($out, [$row['date'], $row['fullname'], $row['title'], $row['amount'], $row['unit'], $row['eco_total'], $row['biz_total']]);
    }
    fclose($out);
    exit();
}

// ภาพรวมสรุปยอด
$sum = $conn->query("SELECT COALESCE(SUM(amount),0) AS total_amt, COALESCE(SUM(eco_total),0) AS total_eco, COALESCE(SUM(biz_total),0) AS total_biz FROM records WHERE status = 'approved'")->fetch();

// ข้อมูลสำหรับกราฟแท่ง Offline CSS แยกตามประเภทขยะ
$chart_data = $conn->query("SELECT i.title, COALESCE(SUM(r.biz_total),0) AS val FROM items i LEFT JOIN records r ON i.id = r.item_id AND r.status = 'approved' GROUP BY i.id")->fetchAll();
$max_val = 1;
foreach ($chart_data as $c) { if ($c['val'] > $max_val) $max_val = $c['val']; }

// รายการที่อนุมัติแล้วทั้งหมด
$records = $conn->query("SELECT r.*, u.fullname, i.title, i.unit FROM records r JOIN users u ON r.user_id = u.id JOIN items i ON r.item_id = i.id WHERE r.status = 'approved' ORDER BY r.id DESC")->fetchAll();
$menus = $conn->query("SELECT * FROM menus WHERE allow_role IN ('all', 'super_user')")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เจ้าของกิจการ (Owner) - ECO BIZ</title>
    <style>
        .bar-wrap { width: 100%; max-width: 500px; background: #eee; margin: 5px 0 12px; border-radius: 4px; }
        .bar { background: #2e7d32; color: #fff; padding: 5px 8px; border-radius: 4px; font-size: 14px; white-space: nowrap; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="no-print">
    <h2>ผู้บริหาร / เจ้าของกิจการ: <?= htmlspecialchars($_SESSION['fullname']) ?></h2>
    <a href="?export=csv">[📥 ส่งออกรายงาน Excel (.csv)]</a> | 
    <a href="#" onclick="window.print(); return false;">[🖨️ ปริ้นรายงาน A4]</a> | 
    <a href="update_profile.php">[แก้ไขข้อมูลส่วนตัว]</a> | 
    <a href="logout.php">[ออกจากระบบ]</a>
    <br><br>
    <?php foreach ($menus as $m): ?>
        <a href="<?= htmlspecialchars($m['target_url']) ?>" <?= $m['menu_type'] == 'external' ? 'target="_blank"' : '' ?>>
            [<?= htmlspecialchars($m['menu_name']) ?>]
        </a> 
    <?php endforeach; ?>
    <hr>
</div>

<h2>รายงานสรุปผลประกอบการร้าน SONGTAN (ECO BIZ)</h2>
<ul>
    <li><strong>ปริมาณรับซื้อสะสมรวม:</strong> <?= number_format($sum['total_amt'], 2) ?> หน่วย</li>
    <li><strong>แต้มรักษ์โลกที่แจกให้ลูกค้าแล้ว:</strong> <?= number_format($sum['total_eco'], 2) ?> แต้ม</li>
    <li><strong>รายได้ / มูลค่าธุรกิจสุทธิ:</strong> <?= number_format($sum['total_biz'], 2) ?> บาท</li>
</ul>
<hr>

<h3>กราฟแสดงรายได้แยกตามประเภทขยะ (Offline CSS Chart)</h3>
<?php foreach ($chart_data as $c): 
    $pct = ($c['val'] / $max_val) * 100;
?>
    <div><?= htmlspecialchars($c['title']) ?> : <strong><?= number_format($c['val'], 2) ?> บาท</strong></div>
    <div class="bar-wrap">
        <div class="bar" style="width: <?= max($pct, 5) ?>%;"><?= number_format($pct, 0) ?>%</div>
    </div>
<?php endforeach; ?>
<hr>

<h3>ตารางประวัติรายการที่อนุมัติแล้วทั้งหมด</h3>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <tr>
        <th>วันที่</th>
        <th>ลูกค้า</th>
        <th>ประเภทขยะ</th>
        <th>จำนวน</th>
        <th>แต้มลูกค้า</th>
        <th>มูลค่าร้าน (บาท)</th>
    </tr>
    <?php foreach ($records as $r): ?>
    <tr>
        <td><?= $r['date'] ?></td>
        <td><?= htmlspecialchars($r['fullname']) ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= $r['amount'] ?> <?= htmlspecialchars($r['unit']) ?></td>
        <td><?= number_format($r['eco_total'], 2) ?></td>
        <td><?= number_format($r['biz_total'], 2) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
