<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$role = $_SESSION['role'];
$home = ($role == 'super_user') ? 'index_owner.php' : (($role == 'admin') ? 'index_admin.php' : 'index_user.php');

if (isset($_POST['update'])) {
    $fullname = trim($_POST['fullname']);
    $new_pass = $_POST['new_password'];

    if (!empty($new_pass)) {
        $hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET fullname = ?, password = ? WHERE id = ?");
        $stmt->execute([$fullname, $hash, $uid]);
    } else {
        $stmt = $conn->prepare("UPDATE users SET fullname = ? WHERE id = ?");
        $stmt->execute([$fullname, $uid]);
    }

    $_SESSION['fullname'] = $fullname;
    echo "<script>alert('บันทึกข้อมูลส่วนตัวสำเร็จ'); window.location='$home';</script>";
    exit();
}

$stmt = $conn->prepare("SELECT username, fullname FROM users WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลส่วนตัว - ECO BIZ</title>
</head>
<body>

<h2>แก้ไขข้อมูลส่วนตัว</h2>
<form method="post">
    <label>ชื่อผู้ใช้ (แก้ไขไม่ได้):</label><br>
    <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled><br><br>

    <label>ชื่อ-นามสกุลจริง:</label><br>
    <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required><br><br>

    <label>รหัสผ่านใหม่ (เว้นว่างไว้หากไม่ต้องการเปลี่ยน):</label><br>
    <input type="password" name="new_password"><br><br>

    <button type="submit" name="update">บันทึกการเปลี่ยนแปลง</button>
</form>
<br>
<a href="<?= $home ?>">กลับหน้าหลัก</a>

</body>
</html>
