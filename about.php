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
    <title>دليلي - عن الموقع</title>
    <style>
        .about-hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: var(--color-obsidian);
            overflow: hidden;
        }

        .about-hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            opacity: 0.8;
        }

        .about-hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-glow {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(212, 163, 115, 0.3) 0%, transparent 70%);
            z-index: 1;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .hero-content-wrap {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-content-wrap h1 {
            font-size: 8rem;
            color: var(--color-sand);
            text-shadow: 0 4px 20px rgba(0,0,0,0.5);
            line-height: 1;
        }

        .editorial-section {
            padding: var(--spacing-xl) 8vw;
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 5vw;
            align-items: center;
            background: var(--color-obsidian);
        }

        .image-block {
            grid-column: 1 / span 5;
            height: 500px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.6);
            border-radius: var(--radius-sm);
            overflow: hidden;
        }

        .image-block img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .text-block {
            grid-column: 7 / span 6;
            text-align: right;
        }

        .text-block h2 {
            font-size: 4.5rem;
            line-height: 1.1;
            margin-bottom: var(--spacing-lg);
            color: #fff;
        }

        .text-block p {
            font-size: 1.1rem;
            color: rgba(240, 235, 225, 0.6);
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .mission-grid {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0;
            margin-top: 100px;
            border-top: 1px solid rgba(240, 235, 225, 0.1);
            padding-top: 60px;
        }

        .mission-item {
            padding: 40px;
            border-right: 1px solid rgba(240, 235, 225, 0.1);
            text-align: center;
        }

        .mission-item:last-child {
            border-right: none;
        }

        .mission-item h3 {
            font-size: 2.2rem;
            color: var(--color-amber);
            margin-bottom: 15px;
        }

        .mission-item p {
            color: rgba(240, 235, 225, 0.5);
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Scroll Reveal Animation */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 900px) {
            .editorial-section { display: flex; flex-direction: column; }
            .image-block { width: 100%; height: 350px; }
            .text-block { text-align: center; }
            .mission-grid { grid-template-columns: 1fr; border-top: none; }
            .mission-item { border-right: none; border-bottom: 1px solid rgba(240, 235, 225, 0.1); }
            .hero-content-wrap h1 { font-size: 4.5rem; }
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
            <a href="explore.php">استكشاف المدن</a>
            <a href="about.php" class="active">عن الموقع</a>
            <?php if(isset($_SESSION['user_nickname'])): ?>
                <a href="profile.php">الملف الشخصي</a>
            <?php else: ?>
                <a href="signin.php">تسجيل الدخول</a>
                <a href="form.php">إنشاء حساب</a>
            <?php endif; ?>
            <button class="navbutton" onclick="location.href='add-place.php'">أضف مكانك</button>
        </div>

        <div class="nav-side left">
            <a href="profile.php" class="nav-profile">
                <i class="fa-solid fa-user"></i>
            </a>
        </div>
    </nav>

    <div class="about-hero">
        <div class="about-hero-bg">
            <img src="img/home/root.jpg" alt="Background">
        </div>
        <div class="hero-glow"></div>
        <div class="hero-content-wrap">
            <span class="section-label animate-slide-up stagger-1">رحلة عبر الزمن</span>
            <h1>حكاية <span class="accent-text">دليلي</span></h1>
        </div>
    </div>

    <section class="editorial-section">
        <div class="image-block reveal stagger-1">
            <img src="img/home/pexels-location-493473222-17562861.jpg" alt="About Image">
        </div>
        <div class="text-block reveal stagger-2">
            <span class="section-label">رؤيتنا</span>
            <h2>نحن لا نوثق الأماكن، نحن نروي القصص</h2>
            <p>
                بدأت فكرة "دليلي" من الرغبة في إظهار الجمال الخفي في كل ركن من أركان مصر. نحن نؤمن أن كل مدينة لها روح، وكل شارع له حكاية تستحق أن تروى.
            </p>
            <p>
                من شواطئ الإسكندرية إلى معابد الأقصر، هدفنا هو بناء أكبر منصة تفاعلية تجمع المسافرين والباحثين عن التجربة الأصيلة.
            </p>
        </div>

        <div class="mission-grid reveal stagger-3">
            <div class="mission-item">
                <h3>الدقة</h3>
                <p>نحرص على تقديم معلومات دقيقة ومحدثة عن كل موقع تضمه منصتنا.</p>
            </div>
            <div class="mission-item">
                <h3>التنوع</h3>
                <p>نغطي كافة التصنيفات، من المعالم التاريخية العريقة إلى الأماكن الترفيهية الحديثة.</p>
            </div>
            <div class="mission-item">
                <h3>المجتمع</h3>
                <p>نحن نبني مجتمعاً يتشارك فيه الجميع تجاربهم الخاصة، ليلهم بعضنا البعض.</p>
            </div>
        </div>
    </section>

    <footer class="editorial-footer">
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

    <script>
        // Scroll Reveal Implementation
        const observerOptions = {
            threshold: 0.15
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>
</body>
</html>
