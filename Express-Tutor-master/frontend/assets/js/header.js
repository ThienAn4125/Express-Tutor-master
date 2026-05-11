// frontend/assets/js/header.js
document.addEventListener("DOMContentLoaded", () => {
    const menuToggle = document.getElementById("menuToggle");
    const navMenu = document.getElementById("navMenu");
    const openLoginBtn = document.getElementById("openLogin");
    const modalOverlay = document.querySelector(".modal-overlay");
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    // Toggle menu
    if (menuToggle && navMenu) {
        menuToggle.addEventListener("click", () => {
            navMenu.classList.toggle("active");
            menuToggle.classList.toggle("open");
        });
    }

    // Mở modal đăng nhập khi bấm "Đăng nhập"
    if (openLoginBtn && modalOverlay && loginForm) {
        openLoginBtn.addEventListener("click", () => {
            modalOverlay.style.display = "flex";
            loginForm.classList.add("active");
            registerForm.classList.remove("active");
        });
    }
});
const userName = document.getElementById('userName');
const userDropdown = document.getElementById('userDropdown');

if(userName && userDropdown){
    userName.addEventListener('click', () => {
        userDropdown.style.display = userDropdown.style.display === 'block' ? 'none' : 'block';
    });

    // click ra ngoài đóng dropdown
    document.addEventListener('click', (e) => {
        if (!userName.contains(e.target) && !userDropdown.contains(e.target)) {
            userDropdown.style.display = 'none';
        }
    });
}