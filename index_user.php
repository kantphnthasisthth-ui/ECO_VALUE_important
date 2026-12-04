<?php
session_start();
include("config.php");

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

$u_stmt = $conn->prepare("SELECT fullname, points FROM users WHERE id = ?");
$u_stmt->execute([$uid]);
$user = $u_stmt->fetch();

$menus = $conn->query("SELECT * FROM menus WHERE allow_role IN ('all', 'user')")->fetchAll();
$items = $conn->query("SELECT * FROM items")->fetchAll();

$rec_stmt = $conn->prepare("SELECT r.*, i.title, i.unit FROM records r JOIN items i ON r.item_id = i.id WHERE r.user_id = ? ORDER BY r.id DESC");
$rec_stmt->execute([$uid]);
$records = $rec_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>หน้าหลักสมาชิก - ECO BIZ</title>
</head>
<body>

<h2>ยินดีต้อนรับ: <?= htmlspecialchars($user['fullname']) ?></h2>
<a href="update_profile.php">แก้ไขข้อมูลส่วนตัว</a> | 
<a href="logout.php">ออกจากระบบ</a>
<hr>

<h3>เมนูลัด</h3>
<?php foreach ($menus as $m): ?>
    <a href="<?= htmlspecialchars($m['target_url']) ?>" <?= $m['menu_type'] == 'external' ? 'target="_blank"' : '' ?>>
        [<?= htmlspecialchars($m['menu_name']) ?>]
    </a> 
<?php endforeach; ?>
<hr>

<h3>แต้มรักษ์โลกสะสมของคุณ: <?= number_format($user['points'], 2) ?> แต้ม</h3>
<p>เป้าหมาย: สะสมครบ 500 แต้ม/กก. รับหลอดไฟ Solar Cell หรือ กระเป๋าผ้าฟรีกลับบ้าน!</p>
<hr>

<h3>ส่งรายการขายขยะ / รีไซเคิล</h3>
<form action="save_sell.php" method="post">
    <label>เลือกประเภทขยะ:</label><br>
    <select name="item_id" required>
        <?php foreach ($items as $i): ?>
            <option value="<?= $i['id'] ?>">
                <?= htmlspecialchars($i['title']) ?> (ได้ <?= $i['eco_rate'] ?> แต้ม/<?= htmlspecialchars($i['unit']) ?>)
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>จำนวน / น้ำหนัก:</label><br>
    <input type="number" step="0.01" name="amount" min="0.1" required><br><br>

    <button type="submit" name="save_sell">ส่งรายการให้แอดมินตรวจสอบ</button>
</form>
<hr>

<h3>ประวัติการส่งรายการของคุณ</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>วันที่</th>
        <th>รายการ</th>
        <th>จำนวน</th>
        <th>แต้มที่ได้</th>
        <th>สถานะ</th>
    </tr>
    <?php foreach ($records as $r): ?>
    <tr>
        <td><?= $r['date'] ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= $r['amount'] ?> <?= htmlspecialchars($r['unit']) ?></td>
        <td><?= number_format($r['eco_total'], 2) ?></td>
        <td><?= $r['status'] == 'approved' ? 'อนุมัติแล้ว' : 'รออนุมัติ' ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
