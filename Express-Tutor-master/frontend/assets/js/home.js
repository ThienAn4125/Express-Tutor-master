document.addEventListener('DOMContentLoaded', () => {
    const openModal = () => {
        const modalOverlay = document.getElementById('modalOverlay');
        if (modalOverlay) modalOverlay.style.display = 'flex';
    }

    document.getElementById('btnStart')?.addEventListener('click', e => { e.preventDefault(); openModal(); });
    document.getElementById('btnCTA')?.addEventListener('click', e => { e.preventDefault(); openModal(); });
});