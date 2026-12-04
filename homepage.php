<?php
session_start();
include("config.php");

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'super_user') header("Location: index_owner.php");
    elseif ($_SESSION['role'] == 'admin') header("Location: index_admin.php");
    else header("Location: index_user.php");
    exit();
}

$items = $conn->query("SELECT * FROM items ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SONGTAN - สะสมแต้มรักษ์โลก</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body{
            background-im
            background-size: cover;
            background-position: center;
        }
        .navbar{
            background: #feffff;
            color: #fff;
        }
        .btn-pill:hover {
    background: #146c43 !important;
    color: #fff !important;
}

    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand bg-success shadow-sm py-3">
   <div class="container">
    <div class="d-flex align-items-center gap-3">
        <a class="navbar-brand fw-bold text-dark" style="font-size: 35px;" href="homepage.php">♻️ Eco Biz</a>
        <button type="button" onclick="togglePromo()" class="btn btn-light btn-pill btn-lg rounded-pill shadow-sm">
            โปรโมชั่น
        </button>
    </div>

    <a href="login.php" class="btn btn-light btn-pill btn-lg  rounded-pill shadow-sm ms-auto">
        เข้าสู่ระบบ
    </a>
</div>
</nav>


    <div id="promoBox" class="mx-auto mt-4" style="max-width: 700px; display: none;">
        <div class="card border-0 shadow rounded-4 p-4 bg-white">
            <div class="alert alert-success border-0 rounded-4 p-4 mb-3 text-center">
                <h3 class="fw-bold text-success mb-2">🌟 โปรโมชั่นพิเศษสำหรับสมาชิก!</h3>
                <p class="fs-4 mb-0">
                    ขายขยะสะสมครบ <strong>500 แต้ม/กก.</strong><br>
                    รับ <strong>หลอดไฟ Solar Cell</strong> หรือ <strong>กระเป๋าผ้า</strong> ฟรีกลับบ้านทันที!
                </p>
            </div>

            <?php if (count($items) > 0): ?>
                <h5 class="fw-bold text-dark mb-3">📋 รายการที่ร่วมสะสมแต้มวันนี้:</h5>
                <ul class="list-group list-group-flush fs-5">
                    <?php foreach ($items as $i): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span><?= htmlspecialchars($i['title']) ?></span>
                        <span class="badge bg-success rounded-pill px-3 py-2">+<?= number_format($i['eco_rate'], 0) ?> แต้ม/<?= htmlspecialchars($i['unit']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function togglePromo() {
    var box = document.getElementById("promoBox");
    box.style.display = (box.style.display === "none") ? "block" : "none";
}
</script>

</body>
</html>
