<?php
// เชื่อมต่อฐานข้อมูล eco_biz ด้วยตัวแปร $conn ตามสไตล์ GREEN_RETURN
$conn = new PDO("mysql:host=localhost;dbname=eco_biz;charset=utf8mb4", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
