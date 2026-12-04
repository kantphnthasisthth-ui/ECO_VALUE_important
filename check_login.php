<?php
session_start();
include("config.php");

$user = trim($_POST['username'] ?? '');
$pass = $_POST['password'] ?? '';

// ค้นหาผู้ใช้จากฐานข้อมูลแบบปลอดภัย (กัน SQL Injection)
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$user]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// ตรวจสอบรหัสผ่านที่เข้ารหัสไว้ (เกณฑ์ 3.5.4.1)
if ($row && password_verify($pass, $row['password'])) {
    // เช็กว่าโดนแอดมินระงับสิทธิ์หรือไม่ (เกณฑ์ 3.5.4.3)
    if ($row['status'] !== 'active') {
        echo "<script>alert('บัญชีของท่านถูกระงับการใช้งาน กรุณาติดต่อผู้ดูแลระบบ'); window.location='login.php';</script>";
        exit();
    }

    // เก็บ Session และแยกเส้นทางตาม 3 สิทธิ์ (เกณฑ์ 3.5.4.1)
    $_SESSION['user_id']  = $row['id'];
    $_SESSION['fullname'] = $row['fullname'];
    $_SESSION['role']     = $row['role'];

    if ($row['role'] === 'super_user') {
        header("Location: index_owner.php");
    } elseif ($row['role'] === 'admin') {
        header("Location: index_admin.php");
    } else {
        header("Location: index_user.php");
    }
    exit();
} else {
    echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!'); window.location='login.php';</script>";
    exit();
}
?>
