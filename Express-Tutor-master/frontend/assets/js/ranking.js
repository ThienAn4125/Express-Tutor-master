document.addEventListener("DOMContentLoaded", () => {
  const tables = document.querySelectorAll(".ranking-table");

  tables.forEach(table => {
    const rows = table.querySelectorAll("tr");

    // Bỏ qua hàng tiêu đề
    rows.forEach((row, index) => {
      if (index === 0) return;

      if (index === 1) row.classList.add("top1");
      else if (index === 2) row.classList.add("top2");
      else if (index === 3) row.classList.add("top3");
    });
  });
});
