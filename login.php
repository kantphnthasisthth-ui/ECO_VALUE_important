<?php
session_start();
include("config.php");

if (isset($_POST['login'])) {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $row = $stmt->fetch();

    if ($row && password_verify($pass, $row['password'])) {

        if ($row['status'] != 'approved') {
            echo "<script>alert('บัญชีของคุณยังไม่ได้รับการอนุมัติ'); window.location='login.php';</script>";
            exit();
        }

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] == 'super_user') {
            header("Location: index_owner.php");
        } elseif ($row['role'] == 'admin') {
            header("Location: index_admin.php");
        } else {
            header("Location: index_user.php");
        }
        exit();

    } else {
        echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง'); window.location='login.php';</script>";
        exit();
    }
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
        .btn-anim {
            transition: transform 0.15s ease, 
            background-color 0.15s ease, 
            box-shadow 0.15s ease;
        }
        .btn-anim:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(118, 128, 124, 0.35);
        }
        .btn-anim:active {
            transform: scale(0.92);
        }

    </style>
</head>
<body>
    <br><br><br><br><br>
     <div class="container py-4" style="max-width: 32%;">
        <div class="justify-content-conter">
            <div class="card-col-md-4">
                <div class="card sahdow p-5">
                    <center><h1 class="fw-bold" style="color: #064d2f; font-size: 45px;">Eco ♻ Biz</h1><br>
                    <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="col-2 col-form-label"></label>
                        <div class="col-9">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="col-2 col-form-label"></label>
                        <div class="col-9">
                            <input type="Password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label></label>
                        <div class="col-9">
                            <input type="submit" name="login" class="btn-solid btn-anim" style="background: #077c91; color: #ffffff;"value="เข้าสู่ระบบ">
                             <a href="register.php" class="btn-solid btn-anim theme-success" style="background: #049671; color: #ffffff;">สมัครสมาชิก</a>
                             <a href="forgot.php" class="btn-solid btn-anim" style="background: #939da0; color: #ffffff;">ลืมรหัสผ่าน</a>
                        </div>
                    </div><br>

                    </form>
                 </center>

                </div>
            </div>
        </div>
    </div>
</body>
</html>


    
