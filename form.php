<?php
session_start();
include "config.php";
if (isset($_POST['btn'])){
    $fullname = $_POST['fullname'];
    $username = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $checkpass = $_POST['checkpassword'];
    $checkemail = "SELECT * FROM `user-data` WHERE email = '$email'"; 
    $result = mysqli_query($conn, $checkemail);

    if(mysqli_num_rows($result) > 0){
        ?>
        <script>
            alert("هذا البريد مسجل بالفعل!");
            window.history.back(); // بيرجع المستخدم لبياناته اللي كتبها
        </script>
        <?php
        exit(); 
    }
    if($password !== $checkpass){
                ?>
                <script>
                    alert("اعد كتابه كلمه المرور!");
                    window.history.back(); // بيرجع المستخدم لبياناته اللي كتبها
                </script>
                <?php
                exit();
            }

    $sql = "INSERT INTO `user-data` (fullname, username, email, password) 
            VALUES ('$fullname', '$username', '$email', '$password')";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['user_id'] = mysqli_insert_id($conn); // إضافة الـ ID للسيشن
        $_SESSION['user_nickname'] = $username; 
        header("Location: profile.php");
        exit();
    } 
    else {
        echo "خطأ في التسجيل: " . mysqli_error($conn);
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
    <title>دليلي - إنشاء حساب</title>

    <style>
        :root {
            --color-obsidian: #0b0c10;
            --color-sand: #f0ebe1;
            --color-amber: #d4a373;
            --color-surface: #16181d;
            --font-display: 'Amiri', serif;
            --font-body: 'Cairo', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: var(--font-body);
            background-color: var(--color-obsidian);
            color: var(--color-sand);
            overflow-x: hidden;
        }

        .auth-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 120px 20px 60px; /* Space for navbar and footer separation */
            z-index: 10;
        }

        /* --- Background --- */
        .auth-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
        }

        .auth-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .auth-bg .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, var(--color-obsidian) 5%, rgba(11,12,16,0.7) 50%, rgba(11,12,16,0.85) 100%);
        }

        /* --- Footer Theme Sync (Separated - Dark) --- */
        .editorial-footer {
            background: rgba(22, 24, 29, 0.75) !important;
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-top: 1px solid rgba(240, 235, 225, 0.08) !important;
            padding: 64px 5vw !important;
        }

        /* --- Logo Title --- */
        .auth-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            z-index: 10;
        }

        .auth-brand .icona {
            color: var(--color-amber);
            font-size: 48px;
        }

        .auth-brand .brand-name {
            font-family: var(--font-display);
            font-size: 3rem;
            color: var(--color-sand);
        }

        /* --- Form Card --- */
        .auth-card {
            position: relative;
            z-index: 10;
            background: rgba(22, 24, 29, 0.75);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(240, 235, 225, 0.08);
            border-radius: 16px;
            padding: 40px 45px;
            width: 100%;
            max-width: 420px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .auth-header {
            font-family: var(--font-display);
            font-size: 2.2rem;
            color: var(--color-sand);
            margin: 0 0 30px;
            font-weight: 400;
        }

        /* --- Input Fields --- */
        .input-group {
            position: relative;
            width: 100%;
            margin-bottom: 16px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 20px 14px 45px;
            background: rgba(240, 235, 225, 0.06);
            border: 1px solid rgba(240, 235, 225, 0.12);
            border-radius: 8px;
            color: var(--color-sand);
            font-family: var(--font-body);
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.3s ease, background 0.3s ease;
            box-sizing: border-box;
            direction: rtl;
        }

        .input-group input::placeholder {
            color: rgba(240, 235, 225, 0.4);
            text-align: right;
        }

        .input-group input:focus {
            border-color: var(--color-amber);
            background: rgba(240, 235, 225, 0.1);
        }

        .input-group .icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(240, 235, 225, 0.3);
            font-size: 14px;
            transition: color 0.3s ease;
            pointer-events: none;
        }

        .input-group input:focus ~ .icon {
            color: var(--color-amber);
        }

        .input-group input:not(:placeholder-shown) ~ .icon {
            opacity: 0;
            visibility: hidden;
        }

        /* --- Terms --- */
        .terms-row {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            margin: 8px 0 24px;
            direction: rtl;
        }

        .terms-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--color-amber);
            cursor: pointer;
            flex-shrink: 0;
        }

        .terms-row label {
            color: rgba(240, 235, 225, 0.7);
            font-size: 0.85rem;
            cursor: pointer;
        }

        /* --- Button --- */
        .auth-btn {
            width: 100%;
            padding: 14px;
            background: var(--color-amber);
            color: var(--color-obsidian);
            border: none;
            border-radius: 8px;
            font-family: var(--font-body);
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .auth-btn:hover {
            background: #e6b788;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 163, 115, 0.3);
        }

        /* --- Bottom Link --- */
        .auth-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            direction: rtl;
        }

        .auth-footer p {
            color: rgba(240, 235, 225, 0.6);
            font-size: 0.9rem;
            margin: 0;
        }

        .auth-footer a {
            color: var(--color-amber);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s ease;
        }

        .auth-footer a:hover {
            color: #e6b788;
        }

        @media (max-width: 500px) {
            .auth-card {
                margin: 0 15px;
                padding: 30px 25px;
            }
            .auth-brand .brand-name { font-size: 2.2rem; }
            .auth-brand .icona { font-size: 36px; }
        }
    </style>
</head>
<body>
    <div class="auth-bg">
        <img src="img/home/root.jpg" alt="">
        <div class="overlay"></div>
    </div>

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
            <a href="form.php" class="active">إنشاء حساب</a>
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

        <form action="" method="POST" class="auth-card animate-slide-up">
            <p class="auth-header">إنشاء حساب جديد</p>
            
            <div class="input-group">
                <input type="text" name="fullname" placeholder="الاسم الكامل" required>
                <i class="fa-solid fa-user icon"></i>
            </div>
            
            <div class="input-group">
                <input type="text" name="name" placeholder="اسم المستخدم" required>
                <i class="fa-solid fa-gem icon"></i>
            </div>
            
            <div class="input-group">
                <input type="email" name="email" placeholder="البريد الالكتروني" required>
                <i class="fa-solid fa-envelope icon"></i>
            </div>
            
            <div class="input-group">
                <input type="password" name="password" placeholder="كلمه المرور" required>
                <i class="fa-solid fa-eye-slash icon"></i>
            </div>
            
            <div class="input-group">
                <input type="password" name="checkpassword" placeholder="تأكيد كلمه المرور" required>
                <i class="fa-solid fa-eye-slash icon"></i>
            </div>
            
            <div class="terms-row">
                <input type="checkbox" id="terms" required>
                <label for="terms">اوافق علي الشروط و الاحكام</label>
            </div>
            
            <button type="submit" class="auth-btn" name="btn">تسجيل</button>
            
            <div class="auth-footer">
                <p>لدي حساب بالفعل</p>
                <a href="signin.php">تسجيل الدخول</a>
            </div>
        </form>
    </div>
    
</body>
</html>
