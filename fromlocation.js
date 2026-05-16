// وظيفة تشغيل الـ GPS (انطلق)
function startNavigation(lat, lng) {
    const mapIframe = document.getElementById('google-map');
    
    // الرابط ده بيستخدم saddr (Start Address) و daddr (Destination Address)
    // saddr=My+Location : دي الكلمة المحجوزة اللي بتخلي جوجل يدور على GPS اليوزر
    const gpsUrl = `https://www.google.com/maps?saddr=My+Location&daddr=${lat},${lng}&output=embed`;

    mapIframe.src = gpsUrl;
    
    if (window.innerWidth < 768) {
        mapIframe.scrollIntoView({ behavior: 'smooth' });
    }
}

// Check for URL parameters when page loads
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const lat = urlParams.get('lat');
    const lng = urlParams.get('lng');
    const q = urlParams.get('q');
    
    if (lat && lng) {
        // Use exact GPS coordinates if available
        startNavigation(lat, lng);
    } else if (q) {
        // Fallback to query
        const mapFrame = document.getElementById('google-map');
        if (mapFrame) {
            mapFrame.src = `https://www.google.com/maps?q=${encodeURIComponent(q)}&output=embed`;
        }
    }
});
