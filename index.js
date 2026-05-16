document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. تفعيل الرابط النشط (Active Link) ---
    const links = document.querySelectorAll('.center a');
    links.forEach(link => {
        if (link.href === window.location.href) {
            link.classList.add('active');
        }
    });

    // --- 2. السلايدر التلقائي (Hero Slider) ---
    let slideIndex = 0;
    let slideTimer;
    const slides = document.getElementsByClassName("slide");
    const dots = document.getElementsByClassName("dot");

    if (slides.length > 0) {
        showSlides();
    }

    function showSlides() {
        for (let i = 0; i < slides.length; i++) {
            slides[i].classList.remove("active");
            if (dots[i]) dots[i].classList.remove("active");
        }
        slideIndex++;
        if (slideIndex > slides.length) { slideIndex = 1; }
        
        if (slides[slideIndex - 1]) slides[slideIndex - 1].classList.add("active");
        if (dots[slideIndex - 1]) dots[slideIndex - 1].classList.add("active");
        
        slideTimer = setTimeout(showSlides, 5000);
    }

    // دالة التحكم اليدوي بالنقط (Dots)
    window.currentSlide = function(n) {
        clearTimeout(slideTimer);
        slideIndex = n - 1; 
        for (let i = 0; i < slides.length; i++) {
            slides[i].classList.remove("active");
            if (dots[i]) dots[i].classList.remove("active");
        }
        slides[slideIndex].classList.add("active");
        if (dots[slideIndex]) dots[slideIndex].classList.add("active");
        slideTimer = setTimeout(showSlides, 5000);
    };

    // --- 3. تحريك الكروت بالأسهم (Slider Logic) ---
    function activateSlider(sliderId, prevSelector, nextSelector) {
        const slider = document.getElementById(sliderId);
        const prevBtn = document.querySelector(prevSelector);
        const nextBtn = document.querySelector(nextSelector);
        
        // المسافة اللي إنتي حددتيها (عرض الكارت + الـ gap)
        const moveDistance = 295; 

        if (slider && prevBtn && nextBtn) {
            
            // السهم اليمين (Next) - يجلب الكروت الجديدة بناءً على تجربتك
            nextBtn.addEventListener('click', () => {
                slider.scrollBy({
                    left: moveDistance, 
                    behavior: 'smooth'
                });
            });

            // السهم الشمال (Prev) - يرجع للكروت السابقة
            prevBtn.addEventListener('click', () => {
                slider.scrollBy({
                    left: -moveDistance, 
                    behavior: 'smooth'
                });
            });
        }
    }

    // تفعيل الأسهم لقسم "الأماكن الأكثر زيارة"
        activateSlider('places-slider', '.editorial-places .prev-btn', '.editorial-places .next-btn');    
    // تفعيل الأسهم لقسم "أين ستكون مغامرتك القادمة" 
    // (تأكدي من إضافة id="adventure-frames" لهذا القسم في الـ HTML)
    activateSlider('adventure-slider', '.dalydiamound .prev-btn', '.dalydiamound .next-btn');

    // --- 4. تغيير الثيم (Activity Select) ---
    const activitySelect = document.getElementById('activity-select');
    const footerElement = document.getElementById('footersection');

    if (activitySelect) {
        activitySelect.addEventListener('change', function() {
            const value = this.value;
            const body = document.body;

            body.classList.remove('bg-archaeological', 'bg-tourist', 'bg-sports');
            if (footerElement) {
                footerElement.classList.remove('footer-archaeological', 'footer-tourist', 'footer-sports');
            }

            if (value && value !== "") {
                body.classList.add(`bg-${value}`);
                if (footerElement) footerElement.classList.add(`footer-${value}`);
            }
        });
    }
});