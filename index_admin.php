<?php
session_start();
include("config.php");

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// อนุมัติสมาชิกใหม่
if (isset($_GET['approve_user'])) {
    $stmt = $conn->prepare("UPDATE users SET status = 'approved' WHERE id = ?");
    $stmt->execute([$_GET['approve_user']]);
    echo "<script>alert('อนุมัติสมาชิกเรียบร้อยแล้ว'); window.location='index_admin.php';</script>";
    exit();
}

// อนุมัติรายการขายขยะ + บวกแต้มเข้าบัญชีลูกค้า
if (isset($_GET['approve_rec'])) {
    $rid = $_GET['approve_rec'];
    $chk = $conn->prepare("SELECT user_id, eco_total FROM records WHERE id = ? AND status = 'pending'");
    $chk->execute([$rid]);
    $rec = $chk->fetch();

    if ($rec) {
        $conn->prepare("UPDATE records SET status = 'approved', approved_by = ? WHERE id = ?")->execute([$admin_id, $rid]);
        $conn->prepare("UPDATE users SET points = points + ? WHERE id = ?")->execute([$rec['eco_total'], $rec['user_id']]);
        echo "<script>alert('อนุมัติรายการและเพิ่มแต้มให้ลูกค้าเรียบร้อยแล้ว'); window.location='index_admin.php';</script>";
        exit();
    }
}

$pending_users = $conn->query("SELECT * FROM users WHERE status = 'pending' ORDER BY id DESC")->fetchAll();
$pending_recs = $conn->query("SELECT r.*, u.fullname, i.title, i.unit FROM records r JOIN users u ON r.user_id = u.id JOIN items i ON r.item_id = i.id WHERE r.status = 'pending' ORDER BY r.id DESC")->fetchAll();
$menus = $conn->query("SELECT * FROM menus WHERE allow_role IN ('all', 'admin')")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผู้ดูแลร้าน (Admin) - ECO BIZ</title>
</head>
<body>

<h2>หน้าผู้ดูแลร้าน: <?= htmlspecialchars($_SESSION['fullname']) ?></h2>
<a href="manage_item.php">[จัดการประเภทขยะ/เรตแต้ม]</a> | 
<a href="manage_menu.php">[จัดการปุ่มเมนูไดนามิก]</a> | 
<a href="update_profile.php">[แก้ไขข้อมูลส่วนตัว]</a> | 
<a href="logout.php">[ออกจากระบบ]</a>
<hr>

<h3>เมนูลัดเพิ่มเติม</h3>
<?php foreach ($menus as $m): ?>
    <a href="<?= htmlspecialchars($m['target_url']) ?>" <?= $m['menu_type'] == 'external' ? 'target="_blank"' : '' ?>>
        [<?= htmlspecialchars($m['menu_name']) ?>]
    </a> 
<?php endforeach; ?>
<hr>

<h3>1. สมาชิกใหม่รออนุมัติ <span style="color:red;">(<?= count($pending_users) ?>)</span></h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ชื่อผู้ใช้</th>
        <th>ชื่อ-นามสกุล</th>
        <th>วันที่สมัคร</th>
        <th>จัดการ</th>
    </tr>
    <?php foreach ($pending_users as $u): ?>
    <tr>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['fullname']) ?></td>
        <td><?= $u['date'] ?></td>
        <td><a href="?approve_user=<?= $u['id'] ?>" onclick="return confirm('ยืนยันอนุมัติสมาชิกคนนี้?')">[อนุมัติสมาชิก]</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<hr>

<h3>2. รายการส่งขยะรออนุมัติ <span style="color:red;">(<?= count($pending_recs) ?>)</span></h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ลูกค้า</th>
        <th>ประเภทขยะ</th>
        <th>จำนวน</th>
        <th>แต้มที่จะได้รับ</th>
        <th>มูลค่าร้าน (บาท)</th>
        <th>จัดการ</th>
    </tr>
    <?php foreach ($pending_recs as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['fullname']) ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= $r['amount'] ?> <?= htmlspecialchars($r['unit']) ?></td>
        <td><?= number_format($r['eco_total'], 2) ?></td>
        <td><?= number_format($r['biz_total'], 2) ?></td>
        <td><a href="?approve_rec=<?= $r['id'] ?>" onclick="return confirm('ยืนยันอนุมัติรายการนี้?')">[อนุมัติแต้ม]</a></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
