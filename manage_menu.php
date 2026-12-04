<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

if (isset($_POST['add_menu'])) {
    $name = trim($_POST['menu_name']);
    $type = $_POST['menu_type'];
    $url = trim($_POST['target_url']);
    $role = $_POST['allow_role'];

    $stmt = $conn->prepare("INSERT INTO menus (menu_name, menu_type, target_url, allow_role, created_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $type, $url, $role, $uid]);
    echo "<script>alert('เพิ่มปุ่มเมนูไดนามิกสำเร็จ'); window.location='manage_menu.php';</script>";
    exit();
}

if (isset($_GET['del'])) {
    $stmt = $conn->prepare("DELETE FROM menus WHERE id = ?");
    $stmt->execute([$_GET['del']]);
    echo "<script>alert('ลบเมนูสำเร็จ'); window.location='manage_menu.php';</script>";
    exit();
}

$menus = $conn->query("SELECT * FROM menus ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการปุ่มเมนูไดนามิก - ECO BIZ</title>
</head>
<body>

<h2>จัดการปุ่มเมนูไดนามิก (Dynamic Menus)</h2>
<a href="index_admin.php">กลับหน้าหลักแอดมิน</a>
<hr>

<form method="post">
    <label>ชื่อปุ่มเมนู:</label><br>
    <input type="text" name="menu_name" required placeholder="เช่น คู่มือแยกขยะ / ตารางแลกของรางวัล"><br><br>

    <label>ประเภทลิงก์:</label><br>
    <select name="menu_type">
        <option value="internal">internal (ไฟล์ในระบบ)</option>
        <option value="external">external (เว็บไซต์ภายนอก)</option>
    </select><br><br>

    <label>URL ปลายทาง:</label><br>
    <input type="text" name="target_url" required placeholder="เช่น update_profile.php หรือ https://..."><br><br>

    <label>สิทธิ์ที่มองเห็นเมนูนี้:</label><br>
    <select name="allow_role">
        <option value="all">ทุกคน (all)</option>
        <option value="user">ลูกค้า (user)</option>
        <option value="admin">แอดมิน (admin)</option>
        <option value="super_user">เจ้าของร้าน (super_user)</option>
    </select><br><br>

    <button type="submit" name="add_menu">เพิ่มปุ่มเมนู</button>
</form>
<hr>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ชื่อเมนู</th>
        <th>ประเภท</th>
        <th>URL ปลายทาง</th>
        <th>สิทธิ์ที่เห็น</th>
        <th>จัดการ</th>
    </tr>
    <?php foreach ($menus as $m): ?>
    <tr>
        <td><?= htmlspecialchars($m['menu_name']) ?></td>
        <td><?= $m['menu_type'] ?></td>
        <td><?= htmlspecialchars($m['target_url']) ?></td>
        <td><?= $m['allow_role'] ?></td>
        <td><a href="?del=<?= $m['id'] ?>" onclick="return confirm('ยืนยันลบเมนูนี้?')">[ลบ]</a></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
