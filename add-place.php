<?php
session_start();
include "config.php";

// 1. التأكد أن المستخدم مسجل دخول
if (!isset($_SESSION['user_id'])) {
    die("<script>alert('يجب تسجيل الدخول أولاً'); window.location.href='signin.php';</script>");
}

$message = "";
$current_user_id = $_SESSION['user_id']; // الـ ID بتاع اليوزر من السيشن

// 2. معالجة الفورم عند الضغط على زر "نشر الوجهة"
if (isset($_POST['submit_place'])) {
    // تنظيف البيانات المدخلة
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    // إعدادات الصورة
    $img_name = $_FILES['main_img']['name'];
    $tmp_name = $_FILES['main_img']['tmp_name'];
    $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

    // توليد اسم إنجليزي فريد للصورة لتجنب مشاكل اللغة العربية في المسار
    $new_img_name = time() . "_" . rand(100, 999) . "." . $ext;
    $upload_path = "img/fromlocation/" . $new_img_name;

    // التأكد من أن الملف صورة فعلاً
    $check = getimagesize($tmp_name);
    if($check !== false) {
        if (move_uploaded_file($tmp_name, $upload_path)) {
            // 3. جملة الـ SQL (إدخال مرة واحدة فقط)
            $sql = "INSERT INTO `places` (`title`, `description`, `city`, `category`, `main-img`, `addedby`) 
                    VALUES ('$title', '$description', '$city', '$category', '$upload_path', '$current_user_id')";
            
            if (mysqli_query($conn, $sql)) {
                // رسالة نجاح وتحويل للبروفايل لمنع التكرار
                echo "<script>alert('تم إضافة المكان بنجاح'); window.location.href='profile.php';</script>";
                exit();
            } else {
                $message = "خطأ في قاعدة البيانات: " . mysqli_error($conn);
            }
        } else {
            $message = "عذراً، حدث خطأ أثناء رفع الصورة للفولدر.";
        }
    } else {
        $message = "الملف المختار ليس صورة صالحة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;700&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <link rel="stylesheet" href="all.css">
    <style>
        :root {
            --color-obsidian: #0b0c10;
            --color-sand: #f0ebe1;
            --color-amber: #d4a373;
            --font-display: 'Amiri', serif;
        }

        body {
            background-color: var(--color-obsidian);
            color: var(--color-sand);
            font-family: var(--font-display);
            overflow-x: hidden;
        }

        .add-place-container {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            min-height: 100vh;
        }

        .side-visual {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 8vw;
            background: #000;
        }

        .side-visual img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.4;
            filter: contrast(1.2) grayscale(0.5);
        }

        .side-content { position: relative; z-index: 2; }
        .side-content h1 { font-size: clamp(3rem, 6vw, 6rem); line-height: 0.9; color: #fff; margin-bottom: 30px; }
        .side-content p { font-size: 1.4rem; color: var(--color-amber); max-width: 450px; line-height: 1.4; }

        .side-form { padding: 120px 8vw 80px; background: var(--color-obsidian); display: flex; flex-direction: column; justify-content: center; }
        .form-wrap { max-width: 600px; }
        .input-block { margin-bottom: 40px; position: relative; }
        .input-block label { display: block; font-size: 1.1rem; color: var(--color-amber); margin-bottom: 12px; }

        .input-block input, .input-block select, .input-block textarea {
            width: 100%; background: rgba(255,255,255,0.03); border: none; border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 15px 0; font-size: 1.3rem; color: #fff; font-family: var(--font-display); outline: none; transition: all 0.4s ease;
        }

        .input-block input:focus, .input-block textarea:focus { border-bottom-color: var(--color-amber); background: rgba(255,255,255,0.05); padding-right: 15px; }

        .premium-upload {
            position: relative; height: 200px; border: 1px dashed rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 15px; cursor: pointer; transition: all 0.4s ease;
        }

        .premium-upload:hover { border-color: var(--color-amber); background: rgba(255,255,255,0.02); }
        .premium-upload input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .premium-upload span { font-size: 1rem; color: rgba(255,255,255,0.4); }

        .luxury-submit {
            width: 100%; padding: 25px; background: var(--color-amber); color: var(--color-obsidian); border: none;
            font-family: var(--font-display); font-weight: 700; font-size: 1.4rem; cursor: pointer; transition: all 0.5s ease; margin-top: 20px;
        }

        .luxury-submit:hover { letter-spacing: 0.2em; background: #fff; transform: translateY(-5px); }

        .luxury-alert { padding: 20px; background: rgba(231, 76, 60, 0.1); border-right: 4px solid #e74c3c; color: #e74c3c; margin-bottom: 40px; }

        .navbar { font-family: var(--font-display) !important; }

        @media (max-width: 1100px) {
            .add-place-container { grid-template-columns: 1fr; }
            .side-visual { height: 40vh; position: relative; padding: 40px; }
            .side-form { padding: 60px 8vw; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-side right">
            <i class="fa-solid fa-map-location-dot icona"></i>
            <div class="text-wrapper"><span class="t1">دليلي</span></div>
        </div>
        <div class="center">
            <a href="index.php">الرئيسية</a>
            <a href="fromLocation.php">الخريطة التفاعلية</a>
            <a href="explore.php">استكشاف المدن</a>
            <a href="about.php">عن الموقع</a>
            <a href="profile.php">الملف الشخصي</a>
            <button class="navbutton" onclick="location.href='add-place.php'">أضف مكانك</button>
        </div>
    </nav>

    <main class="add-place-container">
        <aside class="side-visual">
            <img src="img/home/root.jpg" alt="">
            <div class="side-content">
                <p>مساهمة النخبة</p>
                <h1>خلّد أثرك في <span class="accent-text">تاريخ مصر</span></h1>
                <p style="color: rgba(255,255,255,0.4); font-size: 0.9rem;">أضف وجهتك المفضلة وشارك العالم جمال وسحر المحروسة.</p>
            </div>
        </aside>

        <section class="side-form">
            <div class="form-wrap">
                <?php if ($message): ?>
                    <div class="luxury-alert"><?php echo $message; ?></div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="input-block">
                        <label>عنوان الوجهة</label>
                        <input type="text" name="title" placeholder="مثلاً: قصر البارون" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <div class="input-block">
                            <label>المدينة</label>
                            <select name="city" required>
                                <option value="Cairo">القاهرة</option>
                                <option value="Alexandria">الإسكندرية</option>
                                <option value="Ismailia">الإسماعيلية</option>
                                <option value="Luxor">الأقصر</option>
                            </select>
                        </div>
                        <div class="input-block">
                            <label>التصنيف</label>
                            <select name="category" required>
                                <option value="اماكن ترفيهيه">ترفيه</option>
                                <option value="معالم تاريخية">تاريخ</option>
                                <option value="مطاعم وكافيهات">مطاعم</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-block">
                        <label>تفاصيل الوجهة</label>
                        <textarea name="description" rows="4" placeholder="اسرد لنا ما يميز هذا المكان..." required></textarea>
                    </div>

                    <div class="input-block">
                        <label>التوثيق البصري</label>
                        <div class="premium-upload">
                            <i class="fa-solid fa-camera-retro" style="font-size: 2.5rem; color: var(--color-amber); opacity: 0.6;"></i>
                            <span>أدرج الصورة الرئيسية للمكان</span>
                            <input type="file" name="main_img" required>
                        </div>
                    </div>

                    <button type="submit" name="submit_place" class="luxury-submit">نشر الوجهة الآن</button>
                </form>
            </div>
        </section>
    </main>

    <script>
        gsap.from(".side-content", { opacity: 0, x: -50, duration: 1.5 });
        gsap.from(".form-wrap", { opacity: 0, y: 30, duration: 1, delay: 0.5 });
    </script>
</body>
</html>