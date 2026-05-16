<?php
    include "config.php";
    session_start();

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header("Location: explore.php");
        exit();
    }

    $place_id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql_place = "SELECT * FROM `places` WHERE id = $place_id";
    $result_place = mysqli_query($conn, $sql_place);

    if (!$result_place || mysqli_num_rows($result_place) == 0) {
        header("Location: explore.php");
        exit();
    }

    $place = mysqli_fetch_assoc($result_place);

    if (!mysqli_ping($conn)) {
        mysqli_close($conn);
        include "config.php";
    }

    $sql_imgs = "SELECT * FROM `place-img` WHERE `place-id` = $place_id";
    $result_imgs = mysqli_query($conn, $sql_imgs);
    
    $is_fav = false;
    if(isset($_SESSION['user_nickname'])) {
        $username_esc = mysqli_real_escape_string($conn, $_SESSION['user_nickname']);
        $user_check = mysqli_query($conn, "SELECT id FROM `user-data` WHERE username = '$username_esc'");
        if ($user_check && mysqli_num_rows($user_check) > 0) {
            $uid = mysqli_fetch_assoc($user_check)['id'];
            $fav_check = mysqli_query($conn, "SELECT id FROM `favorites` WHERE user_id = $uid AND place_id = $place_id");
            if($fav_check && mysqli_num_rows($fav_check) > 0) $is_fav = true;
        }
    }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($place['title']); ?> - دليلي</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- 1 Display font, 1 Body font -->
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- GSAP for Cinematic Motion -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="all.css">
    
    <style>
        :root {
            --font-display: 'Amiri', serif;
            --font-ui: 'Outfit', sans-serif;
            --color-obsidian: #0b0c10;
            --color-sand: #f0ebe1;
            --color-amber: #d4a373;
        }
        
        body {
            font-family: var(--font-display);
            background-color: var(--color-obsidian);
            color: var(--color-sand);
            /* Prevent horizontal scroll bug from off-screen animations */
            overflow-x: hidden; 
            width: 100%;
            max-width: 100%;
        }
        
        /* --- AIDA: ATTENTION (Hero) --- */
        .hero-section {
            position: relative;
            height: 100vh;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 120%; /* for GSAP parallax */
            object-fit: cover;
            z-index: 1;
            filter: grayscale(20%) brightness(0.6) contrast(1.1);
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            /* Dark radial wash */
            background: radial-gradient(circle at center, transparent 0%, rgba(11,12,16,0.95) 100%), linear-gradient(to top, var(--color-obsidian) 0%, transparent 40%);
            z-index: 2;
        }
        .hero-content {
            position: relative;
            z-index: 3;
            text-align: center;
            width: 100%;
            max-width: 90rem; /* Ultra-wide container */
            padding: 0 5vw;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .hero-title {
            /* 2-line Iron Rule: Huge clamp size but constrained by width */
            font-size: clamp(4rem, 8vw, 8rem);
            line-height: 1.1;
            color: #fff;
            margin-bottom: 2rem;
            width: 100%;
            max-width: 6xl; 
        }
        
        /* --- AIDA: INTEREST/DESIRE (Typography Scrubbing) --- */
        .text-scrub-container {
            font-size: clamp(2rem, 4vw, 3.5rem);
            line-height: 1.4;
            color: rgba(240, 235, 225, 0.2); 
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        .text-scrub-word {
            color: var(--color-sand);
            opacity: 0.1; /* Starts hidden for GSAP scrub */
        }
        
        /* --- AIDA: DESIRE (Gapless Bento Grid) --- */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 350px;
            gap: 16px;
            grid-auto-flow: dense; /* ZERO empty space */
        }
        .bento-item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            background: rgba(255,255,255,0.02);
        }
        .bento-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Hover Physics */
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1), filter 0.8s ease;
            filter: grayscale(40%) contrast(1.1);
        }
        .bento-item:hover img {
            transform: scale(1.08);
            filter: grayscale(0%) contrast(1.2);
        }
        
        .bento-large { grid-column: span 2; grid-row: span 2; }
        .bento-wide { grid-column: span 2; grid-row: span 1; }
        .bento-tall { grid-column: span 1; grid-row: span 2; }
        .bento-small { grid-column: span 1; grid-row: span 1; }
        
        @media (max-width: 768px) {
            .bento-grid { grid-template-columns: repeat(2, 1fr); }
            .bento-large, .bento-wide, .bento-tall { grid-column: span 2; grid-row: span 1; }
        }
        
        /* --- Buttons --- */
        .cta-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem 3.5rem;
            border-radius: 9999px;
            font-family: var(--font-ui);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
        }
        .cta-primary {
            background: var(--color-sand);
            color: var(--color-obsidian); /* High contrast */
        }
        .cta-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(240, 235, 225, 0.2);
        }
        .cta-outline {
            background: transparent;
            color: var(--color-sand);
            border: 1px solid rgba(240, 235, 225, 0.2);
        }
        .cta-outline:hover {
            border-color: var(--color-sand);
            background: rgba(240, 235, 225, 0.05);
            transform: translateY(-4px);
        }
        .fav-active {
            color: var(--color-error);
            border-color: var(--color-error);
        }
        .fav-active:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: var(--color-error);
        }
    </style>
</head>
<body class="overflow-x-hidden w-full max-w-full">
    
    <!-- Clean Minimal Nav -->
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

    <!-- ATTENTION: Cinematic Hero -->
    <header class="hero-section">
        <img src="<?php echo htmlspecialchars($place['main-img']); ?>" alt="" class="hero-bg" id="heroBg">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="flex items-center gap-4 text-[#d4a373] font-['Outfit'] tracking-[0.2em] uppercase text-sm mb-8 hero-stagger">
                <span><?php echo htmlspecialchars($place['city']); ?></span>
                <span class="w-1 h-1 rounded-full bg-[#d4a373]"></span>
                <span><?php echo htmlspecialchars($place['category']); ?></span>
            </div>
            
            <!-- Ultra-wide container, strict 2-line cap -->
            <h1 class="hero-title hero-stagger w-full max-w-6xl leading-[1.1]"><?php echo htmlspecialchars($place['title']); ?></h1>
            
            <div class="flex gap-6 mt-12 hero-stagger">
                <a href="fromLocation.php?lat=<?php echo urlencode($place['lat']); ?>&lng=<?php echo urlencode($place['lng']); ?>&q=<?php echo urlencode($place['title']); ?>" class="cta-pill cta-primary">الخريطة التفاعلية</a>
                <a href="toggle_favorite.php?id=<?php echo $place_id; ?>" class="cta-pill cta-outline <?php echo $is_fav ? 'fav-active' : ''; ?>">
                    <i class="fa-<?php echo $is_fav ? 'solid' : 'regular'; ?> fa-heart ml-2"></i> <?php echo $is_fav ? 'إزالة' : 'حفظ'; ?>
                </a>
            </div>
        </div>
    </header>

    <!-- INTEREST: GSAP Text Scrubbing (Huge Spacing) -->
    <section class="py-48 px-[5vw] relative z-10 bg-[#0b0c10]">
        <div class="text-scrub-container">
            <?php 
                $desc = htmlspecialchars($place['description']);
                $words = explode(' ', $desc);
                foreach($words as $word) {
                    echo "<span class='text-scrub-word'>$word </span>";
                }
            ?>
        </div>
    </section>

    <!-- DESIRE: Gapless Bento Grid (Zero Empty Space) -->
    <?php if ($result_imgs && mysqli_num_rows($result_imgs) > 0): ?>
    <section class="pb-48 px-[5vw] bg-[#0b0c10]">
        <div class="max-w-[1400px] mx-auto">
            <h2 class="font-display text-5xl text-white mb-16 text-center bento-title">الجمال المعماري والطبيعي</h2>
            <div class="bento-grid">
                <?php 
                $count = 0;
                $classes = ['bento-large', 'bento-tall', 'bento-wide', 'bento-small', 'bento-small', 'bento-wide'];
                while($img = mysqli_fetch_assoc($result_imgs)): 
                    $cls = $classes[$count % count($classes)];
                ?>
                <div class="bento-item <?php echo $cls; ?>">
                    <img src="<?php echo htmlspecialchars($img['img-path']); ?>" alt="Gallery Image">
                </div>
                <?php 
                $count++;
                endwhile; 
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ACTION: Massive Footer CTA -->
    <footer class="bg-[#111318] pt-32 pb-16 px-[5vw] border-t border-white/5">
        <div class="max-w-[1400px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-24 mb-24">
            <div>
                <h2 class="font-display text-6xl text-white mb-8">هل أنت مستعد للاستكشاف؟</h2>
                <a href="search.php" class="cta-pill cta-primary inline-flex">استكشف المزيد</a>
            </div>
            <div class="flex flex-col items-start md:items-end justify-center font-['Outfit']">
                <a href="index.php" class="text-xl text-white/60 hover:text-white mb-4 transition-colors">الرئيسية</a>
                <a href="fromLocation.php" class="text-xl text-white/60 hover:text-white mb-4 transition-colors">الخريطة التفاعلية</a>
                <a href="explore.php" class="text-xl text-white/60 hover:text-white transition-colors">استكشاف المدن</a>
            </div>
        </div>
        <div class="max-w-[1400px] mx-auto flex justify-between items-center pt-8 border-t border-white/5 font-['Outfit'] text-white/40 text-sm">
            <span>&copy; <?php echo date('Y'); ?> دليلي. جميع الحقوق محفوظة.</span>
            <div class="flex gap-6 text-lg">
                <a href="#" class="hover:text-white transition-colors"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="hover:text-white transition-colors"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // GSAP: Hero Parallax
        gsap.to("#heroBg", {
            yPercent: 20,
            ease: "none",
            scrollTrigger: {
                trigger: ".hero-section",
                start: "top top",
                end: "bottom top",
                scrub: true
            }
        });

        // GSAP: Hero Content Entrance
        gsap.from(".hero-stagger", {
            y: 40,
            opacity: 0,
            duration: 1.5,
            stagger: 0.2,
            ease: "power4.out",
            delay: 0.2
        });

        // GSAP: Scrubbing Text Reveal
        const words = gsap.utils.toArray('.text-scrub-word');
        if (words.length > 0) {
            gsap.to(words, {
                opacity: 1,
                stagger: 0.1,
                scrollTrigger: {
                    trigger: ".text-scrub-container",
                    start: "top 80%",
                    end: "bottom 50%",
                    scrub: 1
                }
            });
        }

        // GSAP: Bento Grid Elements Stack Reveal
        if (document.querySelector(".bento-grid")) {
            gsap.from(".bento-title", {
                y: 50, opacity: 0, duration: 1,
                scrollTrigger: { trigger: ".bento-grid", start: "top 90%" }
            });
            
            gsap.from(".bento-item", {
                y: 100,
                opacity: 0,
                duration: 1,
                stagger: 0.1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: ".bento-grid",
                    start: "top 85%"
                }
            });
        }
    </script>
</body>
</html>
