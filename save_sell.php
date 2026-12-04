<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['save_sell'])) {
    $uid = $_SESSION['user_id'];
    $item_id = $_POST['item_id'];
    $amount = floatval($_POST['amount']);

    if ($amount <= 0) {
        echo "<script>alert('กรุณากรอกจำนวนให้มากกว่า 0'); window.location='index_user.php';</script>";
        exit();
    }

    $stmt = $conn->prepare("SELECT eco_rate, biz_rate FROM items WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();

    if ($item) {
        $eco_total = $amount * $item['eco_rate'];
        $biz_total = $amount * $item['biz_rate'];

        $ins = $conn->prepare("INSERT INTO records (user_id, item_id, amount, eco_total, biz_total, status, date) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $ins->execute([$uid, $item_id, $amount, $eco_total, $biz_total]);

        echo "<script>alert('ส่งรายการสำเร็จ! กรุณารอแอดมินตรวจสอบและอนุมัติแต้ม'); window.location='index_user.php';</script>";
        exit();
    }
}
?>
