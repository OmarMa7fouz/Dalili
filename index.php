<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;700&family=Changa:wght@400;700&family=Lalezar&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="all.css">
    <title>دليلي - اكتشف الروح الحقيقية للمدينة</title>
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
            <a href="index.php" class="active">الرئيسية</a>
            <a href="fromLocation.php">الخريطة التفاعلية</a>
            <a href="explore.php">استكشاف المدن</a>
            <a href="about.php">عن الموقع</a>
            <?php 
            session_start();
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

    <div class="editorial-hero">
        <div class="hero-bg-slider">
            <img src="img/home/pexels-saban-cifcibasi-123881420-15167277.jpg" class="hero-img active" alt="Hero 1">
            <img src="img/home/pexels-sergio-hurtado-265552058-14762606.jpg" class="hero-img" alt="Hero 2">
            <img src="img/home/pexels-kalistro666-31091355.jpg" class="hero-img" alt="Hero 3">
            <div class="hero-gradient-overlay"></div>
        </div>
        <div class="hero-content animate-slide-up">
            <h1 class="hero-title">اكتشف<br>الروح الحقيقية</h1>
            <p class="hero-subtitle" style="margin-top: 60px;">دليلك الذكي لاستكشاف مدن مصر بطريقة لم تعهدها من قبل.</p>
        </div>
    </div>

    <div class="editorial-search-section">
        <form action="search.php" method="GET" class="elegant-search-form">
            <div class="search-inputs">
                <select name="city" class="search-select">
                    <option value="" disabled selected>المدينة</option>
                    <option value="Cairo">القاهرة</option>
                    <option value="Alex">الإسكندرية</option>
                    <option value="Ismailia">الإسماعيلية</option>
                    <option value="Sinai">سيناء</option>
                </select>
                <div class="separator"></div>
                <select name="category" class="search-select">
                    <option value="" disabled selected>التصنيف</option>
                    <option value="اماكن اثريه">أماكن أثرية</option>
                    <option value="اماكن ترفيهيه">أماكن ترفيهية</option>
                    <option value="اماكن رياضيه">أماكن رياضية</option>
                </select>
            </div>
            <button class="elegant-search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    <div class="adventure-section section-spacer" id="adventure-section">
        
        <div class="adventure-text-block">
            <h3 class="adventure-p1">مش عارف تلاقي رحلتك المثالية؟</h3>
            <h5 class="adventure-p2">اختبارنا السريع في دقيقة واحدة هيساعدك تلاقي المكان المناسب ليك.</h5>
        </div>
        
        <svg class="map-routes-svg" viewBox="0 0 1000 400" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
            <path class="route-line" d="M50,300 C250,250 350,50 550,200 S850,350 900,220" 
                fill="none" stroke="rgba(240,235,225,0.3)" stroke-width="2.5" stroke-dasharray="10,10" />
            
            <g class="static-airplane" transform="translate(908, 200) rotate(45)">
                <path d="M21 16L21 14L13 9L13 3.5C13 2.67 12.33 2 11.5 2C10.67 2 10 2.67 10 3.5L10 9L2 14L2 16L10 13.5L10 19L8 20.5L8 22L11.5 21L15 22L15 20.5L13 19L13 13.5L21 16Z" fill="rgba(240,235,225,0.6)"/>
            </g>

            <circle cx="50" cy="300" r="4" fill="rgba(240,235,225,0.4)" />
        </svg>

        <div class="polaroid-stack">
            <div class="p-card card-left">
                <div class="p-frame">
                    <img src="img/home/cairo.avif" alt="القاهرة">
                </div>
            </div>

            <div class="p-card card-center">
                <div class="p-frame">
                    <img src="img/home/alex.jpg" alt="الاسكندرية">
                </div>
            </div>

            <div class="p-card card-right">
                <div class="p-frame">
                    <img src="img/home/pexels-zaki25-28322807.jpg" alt="سيناء">
                </div>
            </div>
        </div>

        <button class="inspire-btn" onclick="location.href='search.php'">استكشف!</button>
    </div>

    
    <div>
        <div class="applications section-spacer">
            <h3>دليلك الذكي للانتقالات</h3>
            <div class="frames">
            <div class="frame">
                <a href="">
                    <img src="img/home/pexels-trip-8976321.jpg" alt="">
                    <div class="appoverlay">
                        <div class="apptext">
                            <span class="apptitle"><b>استكشاف المدن</b></span>
                            <span>تعرف علي اماكن يمكنك زيارتها </span>
                        </div>
                    </div>
                </a>
                
            </div>
            <div class="frame">
                <a href="">
                    <img src="img/home/pexels-location-493473222-17562861.jpg" alt="">
                    <div class="appoverlay">
                        <div class="apptext">
                            <span class="apptitle"><b>اضف مكانك</b></span>
                            <span>لمعرفه الاماكن القريبه من موقعك</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="frame">
                <a href="">
                    <img src="img/home/pexels-interactivemap7738879.jpg" alt="">
                    <div class="appoverlay">
                        <div class="apptext">
                            <span class="apptitle"><b>الخريطه التفاعليه</b></span>
                            <span>خريطه تساعدك للوصول الي وجهتك</span>
                        </div>
                    </div>
                </a>
                
            </div>
            <div class="frame">
                <a href="">
                    <img src="img/home/loginframe.jpg" alt="">
                    <div class="appoverlay">
                        <span class="apptitle">يمكنك تسجيل الدخول</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
    
    <div class="editorial-places section-spacer">
        <h2 class="section-title">الأكثر زيارة</h2>

        <button class="arrow-btn prev-btn"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="arrow-btn next-btn"><i class="fa-solid fa-chevron-right"></i></button>

    <div class="places-scroller" id="places-slider">
        <a href="details.php?id=3" class="place-card" style="text-decoration: none;">
            <div class="place-img-wrapper">
                <img src="img/home/Bibliotheca-Alexandrina-webp.webp" alt="Bibliotheca Alexandrina">
            </div>
            <h4 class="place-name">مكتبة الإسكندرية</h4>
        </a>

        <a href="details.php?id=1" class="place-card" style="text-decoration: none;">
            <div class="place-img-wrapper">
                <img src="img/fromlocation/ski-egypt.jpeg" alt="Ski Egypt">
            </div>
            <h4 class="place-name">سكي مصر</h4>
        </a>

        <a href="details.php?id=4" class="place-card" style="text-decoration: none;">
            <div class="place-img-wrapper">
                <img src="img/home/padel-point-asmaailia.webp" alt="Padel point">
            </div>
            <h4 class="place-name">Padel Point</h4>
        </a>

        <a href="details.php?id=5" class="place-card" style="text-decoration: none;">
            <div class="place-img-wrapper">
                <img src="img/home/سانت كاترين.jpg" alt="Saint Catherine">
            </div>
            <h4 class="place-name">سانت كاترين</h4>
        </a>

        <a href="details.php?id=2" class="place-card" style="text-decoration: none;">
            <div class="place-img-wrapper">
                <img src="img/fromlocation/cinema-vox.jpg" alt="Cinema vox">
            </div>
            <h4 class="place-name">Vox Cinema</h4>
        </a>

        <a href="details.php?id=6" class="place-card" style="text-decoration: none;">
            <div class="place-img-wrapper">
                <img src="img/fromlocation/gravity-code-almaza-city-center.jpg" alt="Gravity code">
            </div>
            <h4 class="place-name">Gravity Code</h4>
        </a>
    </div>
</div>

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
        // Simple elegant image fader for hero
        const images = document.querySelectorAll('.hero-img');
        if (images.length > 0) {
            let currentIdx = 0;
            setInterval(() => {
                images[currentIdx].classList.remove('active');
                currentIdx = (currentIdx + 1) % images.length;
                images[currentIdx].classList.add('active');
            }, 6000);
        }

        // Places Slider Navigation
        const placesSlider = document.getElementById('places-slider');
        const prevBtn = document.querySelector('.prev-btn');
        const nextBtn = document.querySelector('.next-btn');

        if (placesSlider && prevBtn && nextBtn) {
            // Because the page is RTL, scrolling logic needs to be adjusted
            // 'left' direction moves towards the end of the content in LTR, but in RTL it's reversed.
            prevBtn.addEventListener('click', () => {
                placesSlider.scrollBy({ left: 300, behavior: 'smooth' }); // Scroll right visually
            });
            nextBtn.addEventListener('click', () => {
                placesSlider.scrollBy({ left: -300, behavior: 'smooth' }); // Scroll left visually
            });
        }
    </script>
</body>
</html>
