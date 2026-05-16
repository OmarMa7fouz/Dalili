<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;700&family=Changa:wght@400;700&family=Lalezar&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="all.css">
    <title>دليلي - استكشف المدن</title>
    <style>
        .explore-header {
            padding: 150px 5vw 80px;
            background: linear-gradient(to bottom, var(--color-bg-2), var(--color-bg-1));
            text-align: center;
        }

        .city-discovery-grid {
            padding: 0 5vw 100px;
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            grid-auto-rows: 250px;
            gap: 20px;
        }

        .city-card {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            text-decoration: none;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.5s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }

        .city-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(212, 163, 115, 0.15);
        }

        .city-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .city-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(11,12,16,0.95), transparent);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 30px;
            opacity: 0.85;
            transition: opacity 0.5s ease;
        }

        .city-card:hover .city-overlay { opacity: 1; }
        .city-card:hover img { transform: scale(1.08); }

        .city-card h3 {
            font-family: var(--font-display);
            font-size: 2.5rem;
            color: var(--color-sand);
            margin: 0;
        }

        .city-card span {
            color: var(--color-amber);
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        /* Asymmetric Layout */
        .city-lg { grid-column: span 8; grid-row: span 2; }
        .city-sm { grid-column: span 4; grid-row: span 2; }
        .city-md { grid-column: span 6; grid-row: span 2; }

        @media (max-width: 768px) {
            .city-lg, .city-sm, .city-md { grid-column: span 12; }
        }
    </style>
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
            <a href="explore.php" class="active">استكشاف المدن</a>
            <a href="about.php">عن الموقع</a>
            <?php if(isset($_SESSION['user_nickname'])): ?>
                <a href="profile.php">الملف الشخصي</a>
            <?php else: ?>
                <a href="signin.php">تسجيل الدخول</a>
                <a href="form.php">إنشاء حساب</a>
            <?php endif; ?>
            <button class="navbutton">أضف مكانك</button>
        </div>

        <div class="nav-side left">
            <a href="profile.php" class="nav-profile">
                <i class="fa-solid fa-user"></i>
            </a>
        </div>
    </nav>

    <header class="explore-header animate-fade-in">
        <span class="section-label animate-slide-up stagger-1">اكتشف كنوز المحافظات</span>
        <h1 class="large-title animate-slide-up stagger-2">مدن <span class="accent-text">مصر</span></h1>
        <p class="section-desc animate-slide-up stagger-3" style="max-width: 600px; margin: 20px auto 0;">
            كل مدينة في مصر تحكي تاريخاً طويلاً. اختر وجهتك القادمة واستكشف أفضل الأماكن والخدمات فيها.
        </p>
    </header>

    <section class="city-discovery-grid">
        <a href="search.php?city=Cairo" class="city-card city-lg animate-scale-in stagger-1">
            <img src="img/home/cairo.avif" alt="القاهرة">
            <div class="city-overlay">
                <span>العاصمة</span>
                <h3>القاهرة</h3>
            </div>
        </a>
        <a href="search.php?city=Alex" class="city-card city-sm animate-scale-in stagger-2">
            <img src="img/home/alex.jpg" alt="الإسكندرية">
            <div class="city-overlay">
                <span>عروس البحر</span>
                <h3>الإسكندرية</h3>
            </div>
        </a>
        <a href="search.php?city=Luxor" class="city-card city-md animate-scale-in stagger-3">
            <img src="img/login/egyptluxor.png" alt="الأقصر">
            <div class="city-overlay">
                <span>مدينة المائة باب</span>
                <h3>الأقصر</h3>
            </div>
        </a>
        <a href="search.php?city=Ismailia" class="city-card city-md animate-scale-in stagger-4">
            <img src="img/home/اسماعيليه.jpg" alt="الإسماعيلية">
            <div class="city-overlay">
                <span>مدينة السحر والجمال</span>
                <h3>الإسماعيلية</h3>
            </div>
        </a>
    </section>

    <footer class="editorial-footer">
        <!-- Reusing same footer -->
        <div class="footer-brand">
            <div class="footer-logo">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>دليلي</span>
            </div>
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
