<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="all.css">
    <link rel="stylesheet" href="fromLocation.css">
    <title>دليلي - الخريطة التفاعلية</title>
</head>
<body>
    <style>
        /* Autohide Navbar for Fullscreen Map */
        .navbar {
            transform: translateY(-100%);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .nav-trigger-zone {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 40px;
            z-index: 1001; /* Higher than navbar */
        }
        .nav-trigger-zone:hover ~ .navbar,
        .navbar:hover {
            transform: translateY(0);
        }
        
        /* Visual indicator to pull down */
        .nav-pull-indicator {
            position: fixed;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(11, 12, 16, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(240,235,225,0.1);
            border-top: none;
            padding: 5px 24px;
            border-radius: 0 0 16px 16px;
            z-index: 1002;
            color: #d4a373;
            font-size: 14px;
            pointer-events: none;
            transition: opacity 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Amiri', serif;
        }
        .nav-trigger-zone:hover ~ .nav-pull-indicator,
        .navbar:hover ~ .nav-pull-indicator {
            opacity: 0;
        }
    </style>

    <div class="nav-trigger-zone"></div>
    <nav class="navbar">
        <div class="nav-side right">
            <i class="fa-solid fa-map-location-dot icona"></i>
            <div class="text-wrapper">
                <span class="t1">دليلي</span>
            </div>
        </div>

        <div class="center">
            <a href="index.php">الرئيسية</a>
            <a href="fromLocation.php" class="active">الخريطة التفاعلية</a>
            <a href="explore.php">استكشاف المدن</a>
            <a href="about.php">عن الموقع</a>
            <a href="form.php">تسجيل الدخول</a>
            <button class="navbutton" onclick="location.href='add-place.php'">أضف مكانك</button>
        </div>

        <div class="nav-side left" onclick="openNav()">
            <button class="sidebar-toggle"><i class="fa-solid fa-bars-staggered menuicon"></i></button>
        </div>
    </nav>
    <div class="nav-pull-indicator">
        <i class="fa-solid fa-chevron-down"></i>
        <span>القائمة</span>
    </div>

    <div id="mySidebar" class="sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    
    <div class="sidebar-header">
        <h3>دليلك الذكي</h3>
        <div class="sidebar-search">
            <input type="text" placeholder="ابحث عن وجهتك...">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
    </div>

    <div class="sidebar-links">
        <a href="index.php"><i class="fa-solid fa-house"></i> الرئيسية</a>
        <a href="#"><i class="fa-solid fa-city"></i> استكشاف المدن</a>
        <a href="javascript:void(0)" onclick="goToSuggested()"><i class="fa-solid fa-map-location-dot"></i> أماكن مقترحة</a>
        <a href="form.php"><i class="fa-solid fa-user"></i> حسابي</a>
    </div>

    <div class="sidebar-footer">
        <p>تابعنا على</p>
        <div class="social-icons">
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-tiktok"></i></a>
        </div>
    </div>
</div>

    <div class="map-wrapper">
    <main class="map-display">
        <iframe 
            id="google-map"
            src="https://www.google.com/maps?q=Cairo&output=embed" 
            allow="geolocation"
            allowfullscreen=""></iframe>
    </main>

    <div id="suggested-overlay" class="suggested-overlay">
        <div class="overlay-header">
            <h3>أماكن سياحية مقترحة</h3>
            <button onclick="closeSuggested()" class="close-overlay">×</button>
        </div>
        
        <div class="overlay-content">
            <?php
            // Fetch suggested places from database
            $sql_suggested = "SELECT id, title, city, `main-img` FROM places ORDER BY RAND() LIMIT 8";
            $result_suggested = mysqli_query($conn, $sql_suggested);

            if ($result_suggested && mysqli_num_rows($result_suggested) > 0) {
                while($row = mysqli_fetch_assoc($result_suggested)) {
                    $img = !empty($row['main-img']) ? htmlspecialchars($row['main-img']) : 'img/placeholder.jpg';
                    $title = htmlspecialchars($row['title']);
                    $city = htmlspecialchars($row['city']);
                    $id = $row['id'];
                    
                    echo "
                    <a href='details.php?id=$id' class='mini-card' style='text-decoration: none;'>
                        <img src='$img' alt='$title'>
                        <div class='mini-info'>
                            <h4>$title</h4>
                            <p>$city</p>
                        </div>
                    </a>";
                }
            } else {
                echo "<p style='color: #fff; text-align: center; width: 100%;'>لا توجد أماكن مقترحة حالياً.</p>";
            }
            ?>
        </div>
    </div>
</div>

<script>
function openNav() {
    document.getElementById("mySidebar").style.width = "300px";
}

function closeNav() {
    document.getElementById("mySidebar").style.width = "0";
}

function goToSuggested() {
    closeNav();
    setTimeout(() => {
        document.getElementById("suggested-overlay").classList.add("active");
    }, 400);
}

function closeSuggested() {
    document.getElementById("suggested-overlay").classList.remove("active");
}

</script>
<script src="fromlocation.js"></script>
</body>
</html>
