<?php
include("config.php");

if (isset($_POST['register'])) {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];
    $cpass = $_POST['confirm_password'];
    $fullname = trim($_POST['fullname']);

    if ($pass !== $cpass) {
        echo "<script>alert('รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน'); window.location='register.php';</script>";
        exit();
    }

    $chk = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $chk->execute([$user]);
    if ($chk->fetch()) {
        echo "<script>alert('ชื่อผู้ใช้นี้มีคนใช้แล้ว กรุณาเปลี่ยนใหม่'); window.location='register.php';</script>";
        exit();
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, role, points, status, date) VALUES (?, ?, ?, 'user', 0, 'pending', NOW())");
    $stmt->execute([$user, $hash, $fullname]);

    echo "<script>alert('สมัครสมาชิกสำเร็จ! กรุณารอผู้ดูแลระบบอนุมัติ'); window.location='login.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ ECO BIZ</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body{
            background-image: url('image/pexels-codioful-7135020.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
        }
        .card{
            background-color: #fafffd;
            background-size: cover;
            background-position: center;
            box-shadow: 0 2px 8px rgb(37, 144, 158);
            min-height: 45vh;
        }
        .btn-anim{
            transition: transform 0.15s ease;
            background-color: 0.15s ease;
            box-shadow: 0.15s ease;
        }
        .btn-anim:hover{
            transform: transletY(-2px);
            box-shadow: rgb(133, 143, 143); 
        }
        .btn-anim:hover{
            transform: scale(0.92);
        }
    </style>
</head>
<body>
    <br><br><br><br>
     <div class="container py-4" style="max-width: 35%;">
        <div class="justify-content-conter">
            <div class="card-col-md-4">
                <div class="card sahdow p-5">
                    <center><h1 class="fw-bold" style="color: #064d2f; font-size: 50px;">Eco ♻ Biz</h1>
                    <p style="color: #5f5d5d; font-size: 14px;">(สมัครสมาชิกใหม่เพื่อเข้าสู่ระบบและใช้งาน)</p>

                    <form method="POST">
                    <div class="mb-3">
                        <label for="username"></label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="ชื่อผู้ใช้(Username)" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="fullname"></label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="ชื่อ-นามสกุล" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password"></label>
                        <div class="col-9">
                            <input type="password" class="form-control" placeholder="รหัสผ่าน" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password"></label>
                        <div class="col-9">
                            <input type="Password" class="form-control" placeholder="ยืนยันรหัสผ่าน" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label></label>
                        <div class="col-9">
                            <input type="submit" name="register" class="btn-solid btn-anim" style="background: #0090d3; color: #fff;" value="เข้าสู่ระบบ">
                             <a href="login.php" class="btn-solid btn-anim" style="background: #989899; color: #fff;">←ย้อนกลับ</a>
                        </div>
                    </div>

                    </form>
                 </center>

                </div>
            </div>
        </div>
    </div>
</body>
</html>


    