document.addEventListener("DOMContentLoaded", () => {
  const subjectBoxes = document.querySelectorAll(".subject-box");

  subjectBoxes.forEach(box => {
    box.addEventListener("click", e => {
      e.preventDefault();

      // Hiệu ứng mờ dần khi chuyển trang
      const targetUrl = box.getAttribute("href");
      document.body.classList.add("fade-out");

      setTimeout(() => {
        window.location.href = targetUrl;
      }, 300);
    });
  });

  // Hiệu ứng hiện dần khi load xong
  document.body.classList.add("fade-in");
});
