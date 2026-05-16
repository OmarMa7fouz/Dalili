<?php
session_start();
include 'config.php';

    // 1. التحقق التلقائي (لو اليوزر عنده Cookie "تذكرني")
    if(!isset($_SESSION['user_id']) && isset($_COOKIE['user_login'])){
        $cookie_user = mysqli_real_escape_string($conn, $_COOKIE['user_login']);
        $sql = "SELECT * FROM `user-data` WHERE username = '$cookie_user'";
        $result = mysqli_query($conn, $sql);
        
        if($row = mysqli_fetch_assoc($result)){
            $_SESSION['user_nickname'] = $row['username'];
            $_SESSION['user_id'] = $row['id'];
            header("Location: profile.php");
            exit();
        }
    }


    if(isset($_POST['signinbtn'])){
        $user = mysqli_real_escape_string($conn, $_POST['username']);
        $pass = $_POST['password'];
        $sql = "SELECT * FROM `user-data` WHERE username = '$user' " ;
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){
            $row = mysqli_fetch_assoc($result);
            // التعديل هنا: استخدام الأقواس المربعة
            if($pass == $row['password']){ 
                $_SESSION['user_nickname'] = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                
                header("Location: profile.php");
                exit();
            } else {
                echo "<script>alert('كلمة المرور غير صحيحة');</script>";
            }
        } else {
            echo "<script>alert('اسم المستخدم غير موجود');</script>";
        }
    }    



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;700&family=Changa:wght@400;700&family=Lalezar&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="all.css">
    <link rel="stylesheet" href="signin.css?v=1.2">
    <title>دليلي - تسجيل الدخول</title>
</head>
<body>

    <nav class="navbar">
        <div class="nav-side right">
            <i class="fa-solid fa-map-location-dot icona"></i>
            <div class="text-wrapper">
                <span class="t1">دليلي</span>
            </div>
        </div>

        <div class="center">
            <a href="index.php">الرئيسية</a>
            <a href="fromLocation.php">الخريطة التفاعلية</a>
            <a href="explore.php">استكشاف المدن</a>
            <a href="about.php">عن الموقع</a>
            <a href="signin.php" class="active">تسجيل الدخول</a>
            <button class="navbutton" onclick="location.href='add-place.php'">أضف مكانك</button>
        </div>

        <div class="nav-side left">
            <a href="profile.php" class="nav-profile">
                <i class="fa-solid fa-user"></i>
            </a>
        </div>
    </nav>

    
    
    <div class="auth-content">
        <div class="auth-brand animate-fade-in">
            <i class="fa-solid fa-map-location-dot icona"></i>
            <span class="brand-name">دليلي</span>
        </div>
        <form action="" method="POST" class="form animate-scale-in">
            <p class="header">تسجيل الدخول</p>
            <div class="input-group">
                <input type="text" class="data" name="username" placeholder="اسم المستخدم" required>
                <i class="fa-solid fa-user icon"></i>
            </div>
            
            <div class="input-group">
                <input type="password" class="data" name="password" placeholder="كلمه المرور" required>
                <i class="fa-solid fa-eye-slash icon"></i>
            </div>
            <div class="check-forget">
                <div class="ckeckcontenar">
                    <input class="check" type="checkbox" value="">
                    <label for="">تذكرني</label>
                </div>
                <div class="forget">
                    <p>نسيت كلمه المرور؟</p>
                </div>
            </div>

            <button type="submit" name="signinbtn">دخول</button>
            
        </form>
    </div>

    
</body>
</html>
