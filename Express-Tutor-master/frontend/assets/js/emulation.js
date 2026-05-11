document.querySelectorAll('.open-form').forEach(btn => {
    btn.addEventListener('click', () => {
        const form = btn.nextElementSibling;
        form.style.display = form.style.display === 'flex' ? 'none' : 'flex';
    });
});

