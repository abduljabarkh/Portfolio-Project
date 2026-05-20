document.addEventListener('DOMContentLoaded', () => {
    const themeBtn = document.getElementById('theme-btn');
    const body = document.body;
    const menu = document.querySelector('#mobile-menu');
    const navLinks = document.querySelector('.nav-links');

    // تبديل الوضع الليلي
    themeBtn.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        themeBtn.textContent = body.classList.contains('dark-mode') ? 'الوضع المضيء ☀️' : 'الوضع الليلي 🌓';
    });

    // تبديل قائمة الجوال
    menu.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        menu.classList.toggle('is-active'); // لإضافة حركة اختيارية للخطوط
    });

    // إغلاق القائمة عند الضغط على أي رابط (للجوال)
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
        });
    });
});