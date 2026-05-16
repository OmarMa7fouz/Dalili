<?php
    include "config.php";
    session_start();

    // 2. استلام البيانات من الفورم (تأكدي أن الفورم في index.php تستخدم method="GET")
    $keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
    $city = isset($_GET['city']) ? mysqli_real_escape_string($conn, $_GET['city']) : '';
    $category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

    // 3. بناء جملة الاستعلام (Query)
    $sql = "SELECT * FROM `places` WHERE 1=1";

    if (!empty($keyword)) {
        $sql .= " AND (title LIKE '%$keyword%' OR description LIKE '%$keyword%')";
    }
    if (!empty($city)) {
        $sql .= " AND city = '$city'";
    }
    if (!empty($category)) {
        $sql .= " AND category = '$category'";
    }

    $result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتائج البحث - دليلي</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;700&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="all.css">
    <style>
        :root {
            --color-obsidian: #0b0c10;
            --color-sand: #f0ebe1;
            --color-amber: #d4a373;
            --color-surface: #16181d;
            --font-display: 'Amiri', serif;
            --font-ui: 'Outfit', sans-serif;
        }

        body {
            font-family: var(--font-display);
            background-color: var(--color-obsidian);
            color: var(--color-sand);
            overflow-x: hidden;
        }

        /* --- Results Header --- */
        .results-header {
            margin-top: 140px;
            padding: 0 10%;
            margin-bottom: 80px;
            text-align: center;
        }

        .results-header h1 {
            font-size: clamp(3rem, 6vw, 5rem);
            line-height: 1;
            margin-bottom: 20px;
            color: #fff;
        }

        .results-header .search-meta {
            font-family: var(--font-ui);
            text-transform: uppercase;
            letter-spacing: 0.15em;
            font-size: 0.8rem;
            color: rgba(240, 235, 225, 0.4);
        }

        .results-header .search-meta span {
            color: var(--color-amber);
        }

        /* --- Results Container --- */
        .results-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 5vw 120px;
            display: flex;
            flex-direction: column;
            gap: 100px;
        }

        /* --- Editorial Card --- */
        .editorial-card {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 60px;
            align-items: center;
            position: relative;
        }

        .editorial-card:nth-child(even) {
            grid-template-columns: 1.2fr 1fr;
        }

        .editorial-card:nth-child(even) .card-visual {
            order: 2;
        }

        .card-visual {
            position: relative;
            height: 450px;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(0,0,0,0.5);
        }

        .card-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .editorial-card:hover .card-visual img {
            transform: scale(1.08);
        }

        /* Professional Favorite Button */
        .fav-pill {
            position: absolute;
            top: 25px;
            right: 25px;
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), background 0.4s ease, border-color 0.4s ease;
            color: #fff;
            text-decoration: none;
        }

        .fav-pill:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.2);
            border-color: var(--color-amber);
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.2);
        }

        .fav-pill.active {
            background: var(--color-amber);
            border-color: var(--color-amber);
            color: var(--color-obsidian);
        }

        .fav-pill i {
            font-size: 1.2rem;
        }

        /* Card Content */
        .card-body {
            text-align: right;
        }

        .meta-context {
            font-family: var(--font-ui);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: var(--color-amber);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body h2 {
            font-size: 3.5rem;
            line-height: 1.1;
            margin-bottom: 30px;
            color: #fff;
        }

        .card-body p {
            font-size: 1.1rem;
            color: rgba(240, 235, 225, 0.6);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            background: var(--color-amber);
            color: var(--color-obsidian);
            padding: 18px 45px;
            border-radius: 100px;
            text-decoration: none;
            font-family: var(--font-ui);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.85rem;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), background 0.4s ease, box-shadow 0.4s ease;
            cursor: pointer;
        }

        .cta-btn:hover {
            transform: translateX(-8px);
            background: #fff;
            box-shadow: 0 15px 30px rgba(212, 163, 115, 0.25);
        }

        /* --- No Results --- */
        .empty-state {
            text-align: center;
            padding: 100px 0;
            grid-column: 1 / -1;
        }

        .empty-state h2 {
            font-size: 2.5rem;
            opacity: 0.3;
            margin-bottom: 40px;
        }

        @media (max-width: 900px) {
            .editorial-card, .editorial-card:nth-child(even) {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .card-visual { height: 300px; }
            .card-visual { order: 1 !important; }
            .card-body { order: 2 !important; text-align: center; }
            .card-body p { margin-left: auto; margin-right: auto; }
            .card-body h2 { font-size: 2.5rem; }
        }
    </style>    
</head>
<body class="overflow-x-hidden w-full max-w-full">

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
            <?php 
            if(isset($_SESSION['user_nickname'])): ?>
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

    <div class="results-section">
        <div class="results-header">
            <h1 class="gsap-reveal-text">نتائج البحث</h1>
            <p class="search-meta gsap-reveal-sub">
                <?php if (!empty($city)) echo "المدينة: <span>$city</span> &nbsp;·&nbsp; "; ?>
                <?php if (!empty($category)) echo "النشاط: <span>$category</span> &nbsp;·&nbsp; "; ?>
                <?php echo "<span>" . mysqli_num_rows($result) . "</span> نتيجة متوفرة"; ?>
            </p>
        </div>

        <div class="results-container">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $is_fav = false;
                    if(isset($_SESSION['user_nickname'])) {
                        $user_check = mysqli_query($conn, "SELECT id FROM `user-data` WHERE username = '".$_SESSION['user_nickname']."'");
                        $uid = mysqli_fetch_assoc($user_check)['id'];
                        $fav_check = mysqli_query($conn, "SELECT id FROM `favorites` WHERE user_id = $uid AND place_id = ".$row['id']);
                        if(mysqli_num_rows($fav_check) > 0) $is_fav = true;
                    }
                    ?>
                    <article class="editorial-card gsap-card-stagger">
                        <div class="card-visual">
                            <a href="toggle_favorite.php?id=<?php echo $row['id']; ?>" class="fav-pill <?php echo $is_fav ? 'active' : ''; ?>">
                                <i class="fa-<?php echo $is_fav ? 'solid' : 'regular'; ?> fa-heart"></i>
                            </a>
                            <img src="<?php echo $row['main-img']; ?>" alt="" class="gsap-image-reveal">
                        </div>

                        <div class="card-body">
                            <div class="meta-context">
                                <i class="fa-solid fa-location-dot"></i>
                                <span><?php echo $row['city']; ?></span>
                                <span>·</span>
                                <span><?php echo $row['category']; ?></span>
                            </div>
                            <h2><?php echo $row['title']; ?></h2>
                            <p><?php echo substr($row['description'], 0, 220); ?>...</p>
                            <a class="cta-btn" href="details.php?id=<?php echo $row['id']; ?>">
                                استكشف المكان <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </article>
                    <?php
                }
            } else {
                echo "<div class='empty-state'>
                        <h2>لم نجد ما تبحث عنه</h2>
                        <a href='index.php' class='cta-btn'>العودة للرئيسية</a>
                    </div>";
            }
            ?>
        </div>
    </div>
    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Header Animations
        gsap.from(".gsap-reveal-text", {
            y: 50,
            opacity: 0,
            duration: 1.2,
            ease: "power4.out"
        });

        gsap.from(".gsap-reveal-sub", {
            y: 20,
            opacity: 0,
            duration: 1,
            delay: 0.3,
            ease: "power3.out"
        });

        // Staggered Card Reveals
        gsap.utils.toArray(".gsap-card-stagger").forEach((card, i) => {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                y: 60,
                opacity: 0,
                duration: 1,
                ease: "power3.out"
            });

            // Image Parallax/Reveal
            const img = card.querySelector(".gsap-image-reveal");
            gsap.from(img, {
                scrollTrigger: {
                    trigger: card,
                    start: "top 80%",
                    scrub: 1.5
                },
                scale: 1.2,
                y: -30
            });
        });
    </script>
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
</body>
</html>
