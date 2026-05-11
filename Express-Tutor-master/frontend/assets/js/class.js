document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalOverlay');
    const closeModal = document.getElementById('closeModal');
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    function openModal(form = 'login') {
        modal.style.display = 'flex';
        if(form === 'login'){
            loginForm.classList.add('active');
            registerForm.classList.remove('active');
        } else {
            loginForm.classList.remove('active');
            registerForm.classList.add('active');
        }
    }

    function closeModalFunc() {
        modal.style.display = 'none';
    }

    closeModal?.addEventListener('click', closeModalFunc);
    showRegister?.addEventListener('click', e => { e.preventDefault(); openModal('register'); });
    showLogin?.addEventListener('click', e => { e.preventDefault(); openModal('login'); });
    window.addEventListener('click', e => { if(e.target === modal) closeModalFunc(); });

    // ==========================
    // TOAST FUNCTION
    // ==========================
    function showToast(message, type = 'info', duration = 3000){
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(()=>{ toast.classList.add('show'); }, 100);
        setTimeout(()=>{ toast.classList.remove('show'); setTimeout(()=>toast.remove(), 400); }, duration);
    }

    // ==========================
    // REGISTER CLASS LOGIC
    // ==========================
    const registerBtn = document.getElementById('registerClassBtn');

    registerBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        const idLop = registerBtn.dataset.lop;
        const idUser = window.userId || null;

        if(!idUser){
            openModal('login');
            showToast('Vui lòng đăng nhập trước khi đăng ký lớp', 'info');
            return;
        }

        registerBtn.disabled = true;
        registerBtn.textContent = 'Đang đăng ký...';

        fetch('backend/register_class.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `id_user=${idUser}&id_lop=${idLop}`
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success'){
                showToast(data.message, 'success');
                registerBtn.textContent = 'Đã đăng ký';
                registerBtn.classList.add('disabled');
            } else {
                showToast(data.message, 'error');
                registerBtn.disabled = false;
                registerBtn.textContent = 'Đăng ký lớp này';
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Lỗi server!', 'error');
            registerBtn.disabled = false;
            registerBtn.textContent = 'Đăng ký lớp này';
        });
    });

});
