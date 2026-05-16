// // وظيفة فتح وإغلاق النافذة
// function toggleModal() {
//     const overlay = document.getElementById('modalOverlay');
    
//     // لو كانت مخفية خليها تظهر، والعكس
//     if (overlay.style.display === "flex") {
//         overlay.style.display = "none";
//     } else {
//         overlay.style.display = "flex";
//     }
// }

// function handleFormSubmit(event) {
//     event.preventDefault(); // منع الصفحة من الريفرش

//     // 1. سحب البيانات النصية (الاسم، المحافظة، المكتشف)
//     const name = document.getElementById('pName').value;
//     const rate = document.getElementById('prate').value;
//     const city = document.getElementById('citySearch').value;
//     const author = document.getElementById('pAuthor').value || "مكتشف مجهول";
    
//     // 2. معالجة الصورة
//     const imageInput = document.getElementById('pImg'); // ده الـ input الـ file
//     const cardsContainer = document.getElementById('cards'); // حاوية الكروت
//     let imageUrl = "img/default-place.jpg"; // صورة افتراضية لو مرفعش صورة

//     // 3. التأكد إن اليوزر اختار ملف
//     if (imageInput.files && imageInput.files[0]) {
//         const reader = new FileReader(); // 4. إنشاء "قارئ ملفات"

//         // 5. بنقول للقارئ: "لما تخلص قراءة الصورة، نفذ الكود ده"
//         reader.onload = function (e) {
//             imageUrl = e.target.result; // 6. ده هو الرابط الجديد للصورة (Base64)

//             // 7. بناء الكارت الجديد (HTML) جوه نفس الفانكشن
//             const newCard = `
//                 <div class="defcard new-card-added">
//                     <a href="#" class="card-link">
//                         <div class="cardimg">
//                             <img src="${imageUrl}" alt="${name}">
//                         </div>
//                         <div class="info">
//                             <h4>${name}</h4>
//                             <span class="rating">${rate} <i class="fa-solid fa-star"></i></span>
//                         </div>
//                     </a>
//                     <div class="action-area">
//                         <button class="defbtn" onclick="startNavigation(30.04, 31.23)">انطلق</button>
//                     </div>
//                 </div>
//             `;

//             // 8. إضافة الكارت الجديد في أول القائمة
//             cardsContainer.insertAdjacentHTML('afterbegin', newCard);

//             // 9. تصفير الفورم وقفل النافذة
//             document.getElementById('addPlaceForm').reset();
//             toggleModal();
//         };

//         // 10. بنبدأ عملية القراءة بجد
//         reader.readAsDataURL(imageInput.files[0]);
//     } else {
//         // لو مرفعش صورة، بنستخدم الصورة الافتراضية فوراً
//         const newCard = `
//             <div class="defcard new-card-added">
//                 <a href="#" class="card-link">
//                     <div class="cardimg">
//                         <img src="${imageUrl}" alt="${name}">
//                     </div>
//                     <div class="info">
//                         <h4>${name}</h4>
//                         <span class="rating">${rate} <i class="fa-solid fa-star"></i></span>
//                     </div>
//                 </a>
//                 <div class="action-area">
//                     <button class="defbtn" onclick="startNavigation(30.04, 31.23)">انطلق</button>
//                 </div>
//             </div>
//         `;
//         cardsContainer.insertAdjacentHTML('afterbegin', newCard);
//         document.getElementById('addPlaceForm').reset();
//         toggleModal();
//     }
    
// }

// // وظيفة الأماكن القريبة
// function getNearbyPlaces() {
//     const mapFrame = document.getElementById('google-map');
//     const suggestionTitle = document.querySelector('.suggestions h3');

//     if (navigator.geolocation) {
//         navigator.geolocation.getCurrentPosition(
//             (position) => {
//                 const lat = position.coords.latitude;
//                 const lon = position.coords.longitude;

//                 // التعديل هنا: استخدام $ قبل القوس والـ Backticks
//                 mapFrame.src = `https://www.google.com/maps?q=${lat},${lon}&z=15&output=embed`;

//                 suggestionTitle.innerText = "أماكن قريبة منك";
//             },
//             (error) => {
//                 suggestionTitle.innerText = "أماكن مقترحة";
//                 alert("برجاء تفعيل الموقع لرؤية الأماكن القريبة منك.");
//             }
//         );
//     } else {
//         alert("المتصفح لا يدعم تحديد الموقع.");
//     }
// }

// // وظيفة تشغيل الـ GPS (انطلق)
// function startNavigation(lat, lng) {
//     const mapIframe = document.getElementById('google-map');
    
//     // الرابط ده بيستخدم saddr (Start Address) و daddr (Destination Address)
//     // saddr=My+Location : دي الكلمة المحجوزة اللي بتخلي جوجل يدور على GPS اليوزر
//     const gpsUrl = `https://www.google.com/maps?saddr=My+Location&daddr=${lat},${lng}&output=embed`;

//     mapIframe.src = gpsUrl;
    
//     if (window.innerWidth < 768) {
//         mapIframe.scrollIntoView({ behavior: 'smooth' });
//     }
// }

function openNav() {
    document.getElementById("mySidebar").style.width = "300px";
}

function closeNav() {
    document.getElementById("mySidebar").style.width = "0";
}

function openNav() {
    document.getElementById("mySidebar").style.width = "300px";
}

function closeNav() {
    document.getElementById("mySidebar").style.width = "0";
}

// الدالة السحرية للربط
function goToSuggested() {
    // 1. نقفل السايد بار الجانبي
    closeNav();

    // 2. نظهر قائمة الأماكن فوق الخريطة
    setTimeout(() => {
        document.getElementById("suggested-overlay").classList.add("active");
    }, 400);
}

// دالة لقفل قائمة الأماكن
function closeSuggested() {
    document.getElementById("suggested-overlay").classList.remove("active");
}