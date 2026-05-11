document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("globalSearchInput");
    const btn = document.getElementById("globalSearchBtn");

    function doSearch() {
        const kw = input.value.trim();
        if (!kw) return;
        window.location.href = `index.php?page=search&keyword=${encodeURIComponent(kw)}`;
    }

    btn.addEventListener("click", doSearch);
    input.addEventListener("keypress", e => { if (e.key === "Enter") doSearch(); });
});
