<?php
session_start();
// نتحقق هل المستخدم مسجل دخول فعلاً؟ لو مش مسجل نرجعه لصفحة اللوجين
if (!isset($_SESSION['user_nickname'])) {
    header("Location: signin.php");
    exit();
}
// ناخد الاسم من "الشنطة" ونحطه في متغير
$username = $_SESSION['user_nickname'];

// الاتصال بقاعدة البيانات
include "config.php";

// Fetch user ID
$user_sql = "SELECT id FROM `user-data` WHERE username = '$username'";
$user_result = mysqli_query($conn, $user_sql);
$user_row = mysqli_fetch_assoc($user_result);
$user_id = $user_row['id'];

// تأمين وجود الـ ID في السيشن عشان الصفحات التانية
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = $user_id;
}

// 1. جلب الأماكن المفضلة (Favorites)
$fav_sql = "SELECT p.* FROM `places` p 
            JOIN `favorites` f ON p.id = f.place_id 
            WHERE f.user_id = '$user_id'";
$fav_result = mysqli_query($conn, $fav_sql);

// 2. جلب الأماكن التي أضافها المستخدم (Added Places) - التعديل الجديد هنا
$added_sql = "SELECT * FROM `places` WHERE `addedby` = '$user_id'";
$added_result = mysqli_query($conn, $added_sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;700&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="all.css">
    <style>
        :root {
            --color-obsidian: #0b0c10;
            --color-sand: #f0ebe1;
            --color-amber: #d4a373;
            --font-display: 'Amiri', serif;
            --font-ui: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--color-obsidian);
            color: var(--color-sand);
            font-family: var(--font-display);
            overflow-x: hidden;
        }

        /* --- Luxury Header --- */
        .profile-header {
            height: 70vh;
            display: flex;
            align-items: center;
            padding: 0 8vw;
            position: relative;
            overflow: hidden;
        }

        .header-bg-mask {
            position: absolute;
            inset: 0;
            z-index: 0;
            opacity: 0.4;
        }

        .header-bg-mask img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header-content {
            position: relative;
            z-index: 2;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 5vw;
        }

        .user-meta h1 {
            font-size: clamp(3rem, 6vw, 6rem);
            line-height: 0.9;
            margin-bottom: 20px;
            color: #fff;
        }

        .user-meta p {
            font-family: var(--font-ui);
            font-size: 1rem;
            color: var(--color-amber);
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .luxury-avatar {
            width: 150px;
            height: 150px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: var(--color-amber);
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        /* --- Stats Bento --- */
        .stats-bento {
            padding: 0 8vw 100px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .stat-card {
            background: var(--color-obsidian);
            padding: 50px 30px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: background 0.4s ease;
        }

        .stat-card:hover { background: rgba(255,255,255,0.02); }

        .stat-card .val {
            font-family: var(--font-ui);
            font-size: 3rem;
            font-weight: 300;
            color: var(--color-amber);
            line-height: 1;
            margin-bottom: 10px;
        }

        .stat-card .label {
            font-family: var(--font-ui);
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(240, 235, 225, 0.4);
        }

        /* --- Sections Shared Style --- */
        .favorites-section, .contributions-section {
            padding: 80px 8vw;
            background: rgba(255,255,255,0.01);
        }

        .section-header {
            margin-bottom: 60px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding-bottom: 20px;
        }

        .section-header h2 {
            font-size: 3.5rem;
            color: #fff;
            margin: 0;
        }

        .accent-text { color: var(--color-amber); }

        .fav-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .fav-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 4px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .fav-card:hover {
            transform: translateY(-10px);
            border-color: var(--color-amber);
            background: rgba(255,255,255,0.04);
        }

        .fav-visual {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .fav-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s ease;
        }

        .fav-card:hover .fav-visual img { transform: scale(1.1); }

        .fav-body { padding: 30px; }

        .fav-body .city-tag {
            font-family: var(--font-ui);
            font-size: 0.8rem;
            color: var(--color-amber);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 15px;
            display: block;
        }

        .fav-body h3 {
            font-size: 2rem;
            margin: 0 0 15px;
            color: #fff;
        }

        .fav-actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .btn-pill {
            padding: 10px 20px;
            border-radius: 100px;
            text-decoration: none;
            font-family: var(--font-ui);
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .btn-view { border: 1px solid rgba(255,255,255,0.2); color: #fff; }
        .btn-view:hover { background: #fff; color: var(--color-obsidian); }

        .btn-remove { border: 1px solid rgba(239, 68, 68, 0.2); color: #ef4444; }
        .btn-remove:hover { background: #ef4444; color: #fff; }

        .btn-edit { border: 1px solid rgba(212, 163, 115, 0.3); color: var(--color-amber); }
        .btn-edit:hover { background: var(--color-amber); color: #fff; }

        .empty-state {
            text-align: center;
            padding: 80px 0;
            font-family: var(--font-display);
            font-size: 1.8rem;
            color: rgba(240, 235, 225, 0.2);
            border: 1px dashed rgba(255,255,255,0.05);
        }

        /* --- Footer --- */
        .editorial-footer {
            padding: 120px 8vw 60px;
            background: #000;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 80px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .footer-logo { display: flex; align-items: center; gap: 15px; font-size: 1.5rem; color: #fff; margin-bottom: 20px; }
        .footer-desc { color: rgba(255,255,255,0.4); line-height: 1.8; max-width: 400px; }
        .footer-nav h4 { font-family: var(--font-ui); color: var(--color-amber); margin-bottom: 25px; text-transform: uppercase; letter-spacing: 0.1em; }
        .footer-nav a { display: block; color: rgba(255,255,255,0.6); text-decoration: none; margin-bottom: 12px; transition: color 0.3s; }
        .footer-nav a:hover { color: #fff; }
        .footer-socials a { font-size: 1.2rem; margin-left: 20px; color: rgba(255,255,255,0.6); }

        .logout-btn {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2);
            color: #EF4444; display: flex; align-items: center; justify-content: center;
            text-decoration: none; transition: all 0.3s ease;
        }
        .logout-btn:hover { background: #EF4444; color: #fff; transform: scale(1.1); }

        @media (max-width: 900px) {
            .fav-grid { grid-template-columns: 1fr; }
            .stats-bento { grid-template-columns: repeat(2, 1fr); }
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
            <a href="profile.php" class="active">الملف الشخصي</a>
            <button class="navbutton" onclick="location.href='add-place.php'">أضف مكانك</button>
        </div>
        <div class="nav-side left">
            <a href="logout.php" class="logout-btn" title="تسجيل الخروج">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>
    </nav>

    <header class="profile-header">
        <div class="header-bg-mask">
            <img src="img/home/pexels-saban-cifcibasi-123881420-15167277.jpg" alt="">
        </div>
        <div class="header-content">
            <div class="user-meta">
                <p>الملف الشخصي</p>
                <h1><?php echo $username; ?></h1>
            </div>
            <div class="luxury-avatar">
                <i class="fa-solid fa-user"></i>
            </div>
        </div>
    </header>

    <section class="stats-bento">
        <div class="stat-card">
            <span class="val"><?php echo mysqli_num_rows($fav_result); ?></span>
            <span class="label">الأماكن المفضلة</span>
        </div>
        <div class="stat-card">
            <span class="val"><?php echo mysqli_num_rows($added_result); ?></span>
            <span class="label">أماكن أضفتها</span>
        </div>
        <div class="stat-card">
            <span class="val">Elite</span>
            <span class="label">مرتبة العضوية</span>
        </div>
        <div class="stat-card">
            <span class="val">2026</span>
            <span class="label">عضو منذ</span>
        </div>
    </section>

    <section class="favorites-section">
        <div class="section-header">
            <h2>مختاراتي <span class="accent-text">المفضلة</span></h2>
            <span style="font-family: var(--font-ui); color: rgba(255,255,255,0.3); font-size: 0.9rem;">قائمتك الشخصية</span>
        </div>

        <div class="fav-grid">
            <?php if (mysqli_num_rows($fav_result) > 0): ?>
                <?php while($place = mysqli_fetch_assoc($fav_result)): ?>
                    <div class="fav-card">
                        <div class="fav-visual">
                            <img src="<?php echo $place['main-img']; ?>" alt="">
                        </div>
                        <div class="fav-body">
                            <span class="city-tag"><?php echo $place['city']; ?></span>
                            <h3><?php echo $place['title']; ?></h3>
                            <div class="fav-actions">
                                <a href="details.php?id=<?php echo $place['id']; ?>" class="btn-pill btn-view">التفاصيل</a>
                                <a href="toggle_favorite.php?id=<?php echo $place['id']; ?>" class="btn-pill btn-remove">إزالة</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1 / -1;">لا توجد أماكن في قائمتك المفضلة.</div>
            <?php endif; ?>
        </div>
    </section>

    <section class="contributions-section">
        <div class="section-header">
            <h2>أماكن <span class="accent-text">شاركتها</span></h2>
            <span style="font-family: var(--font-ui); color: rgba(255,255,255,0.3); font-size: 0.9rem;">مساهماتك في دليلي</span>
        </div>

        <div class="fav-grid">
            <?php if (mysqli_num_rows($added_result) > 0): ?>
                <?php while($added_place = mysqli_fetch_assoc($added_result)): ?>
                    <div class="fav-card">
                        <div class="fav-visual">
                            <img src="<?php echo $added_place['main-img']; ?>" alt="">
                        </div>
                        <div class="fav-body">
                            <span class="city-tag"><?php echo $added_place['city']; ?></span>
                            <h3><?php echo $added_place['title']; ?></h3>
                            <div class="fav-actions">
                                <a href="details.php?id=<?php echo $added_place['id']; ?>" class="btn-pill btn-view">عرض</a>
                                <a href="edit-place.php?id=<?php echo $added_place['id']; ?>" class="btn-pill btn-edit">تعديل</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1 / -1;">لم تقم بإضافة أي أماكن بعد.</div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="editorial-footer">
        <div class="footer-brand">
            <div class="footer-logo"><i class="fa-solid fa-map-location-dot"></i> <span>دليلي</span></div>
            <p class="footer-desc">بوصلتك الرقمية لاستكشاف أجمل معالم مصر بكل سهولة وذكاء.</p>
        </div>
        <div class="footer-nav">
            <h4>روابط سريعة</h4>
            <a href="index.php">الرئيسية</a>
            <a href="fromLocation.php">الخريطة التفاعلية</a>
            <a href="explore.php">استكشاف المدن</a>
        </div>
        <div class="footer-nav">
            <h4>تواصل معنا</h4>
            <div class="footer-socials">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>