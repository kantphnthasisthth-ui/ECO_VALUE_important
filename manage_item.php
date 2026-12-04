<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// เพิ่ม หรือ แก้ไขรายการ
if (isset($_POST['save_item'])) {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $detail = trim($_POST['detail']);
    $unit = trim($_POST['unit']);
    $eco_rate = floatval($_POST['eco_rate']);
    $biz_rate = floatval($_POST['biz_rate']);

    if (!empty($id)) {
        $stmt = $conn->prepare("UPDATE items SET title=?, detail=?, unit=?, eco_rate=?, biz_rate=? WHERE id=?");
        $stmt->execute([$title, $detail, $unit, $eco_rate, $biz_rate, $id]);
        echo "<script>alert('แก้ไขรายการสำเร็จ'); window.location='manage_item.php';</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO items (title, detail, unit, eco_rate, biz_rate, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $detail, $unit, $eco_rate, $biz_rate, $uid]);
        echo "<script>alert('เพิ่มประเภทขยะสำเร็จ'); window.location='manage_item.php';</script>";
    }
    exit();
}

// ลบรายการ
if (isset($_GET['del'])) {
    $stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
    $stmt->execute([$_GET['del']]);
    echo "<script>alert('ลบรายการสำเร็จ'); window.location='manage_item.php';</script>";
    exit();
}

// ดึงข้อมูลมาแก้ไข
$edit = ['id'=>'', 'title'=>'', 'detail'=>'', 'unit'=>'กก.', 'eco_rate'=>'', 'biz_rate'=>''];
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}

$items = $conn->query("SELECT * FROM items ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการประเภทขยะ - ECO BIZ</title>
</head>
<body>

<h2>จัดการประเภทขยะและเรตแต้ม (White-Label Settings)</h2>
<a href="index_admin.php">กลับหน้าหลักแอดมิน</a>
<hr>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit['id'] ?>">
    <label>ชื่อประเภท (เช่น ขวดพลาสติกใส, กระดาษลัง):</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($edit['title']) ?>" required><br><br>

    <label>รายละเอียดเพิ่มเติม:</label><br>
    <input type="text" name="detail" value="<?= htmlspecialchars($edit['detail']) ?>"><br><br>

    <label>หน่วยนับ (เช่น กก., ขวด, ชิ้น):</label><br>
    <input type="text" name="unit" value="<?= htmlspecialchars($edit['unit']) ?>" required><br><br>

    <label>แต้มรักษ์โลกให้ลูกค้า (ต่อหน่วย):</label><br>
    <input type="number" step="0.01" name="eco_rate" value="<?= $edit['eco_rate'] ?>" required><br><br>

    <label>มูลค่ากำไรของร้าน (บาท/ต่อหน่วย):</label><br>
    <input type="number" step="0.01" name="biz_rate" value="<?= $edit['biz_rate'] ?>" required><br><br>

    <button type="submit" name="save_item"><?= !empty($edit['id']) ? 'บันทึกการแก้ไข' : 'เพิ่มรายการใหม่' ?></button>
    <?php if (!empty($edit['id'])): ?><a href="manage_item.php">ยกเลิก</a><?php endif; ?>
</form>
<hr>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ชื่อประเภท</th>
        <th>รายละเอียด</th>
        <th>หน่วย</th>
        <th>แต้มลูกค้า</th>
        <th>มูลค่าร้าน (บาท)</th>
        <th>จัดการ</th>
    </tr>
    <?php foreach ($items as $i): ?>
    <tr>
        <td><?= htmlspecialchars($i['title']) ?></td>
        <td><?= htmlspecialchars($i['detail']) ?></td>
        <td><?= htmlspecialchars($i['unit']) ?></td>
        <td><?= $i['eco_rate'] ?></td>
        <td><?= $i['biz_rate'] ?></td>
        <td>
            <a href="?edit=<?= $i['id'] ?>">[แก้ไข]</a> 
            <a href="?del=<?= $i['id'] ?>" onclick="return confirm('ยืนยันการลบ?')">[ลบ]</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
