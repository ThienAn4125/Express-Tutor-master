document.addEventListener("DOMContentLoaded", () => {
  const overlay = document.getElementById("modalOverlay");
  const loginForm = document.getElementById("loginForm");
  const registerForm = document.getElementById("registerForm");
  const showRegister = document.getElementById("showRegister");
  const showLogin = document.getElementById("showLogin");
  const closeModal = document.getElementById("closeModal");
  const roleSelect = document.getElementById("roleSelect");
  const roleForms = document.querySelectorAll(".role-form");

  // Toggle login/register
  if(showRegister && loginForm && registerForm){
    showRegister.addEventListener("click", e => {
      e.preventDefault();
      loginForm.classList.remove("active");
      registerForm.classList.add("active");
    });
  }

  if(showLogin && loginForm && registerForm){
    showLogin.addEventListener("click", e => {
      e.preventDefault();
      registerForm.classList.remove("active");
      loginForm.classList.add("active");
    });
  }

  // Close modal
  if(closeModal && overlay){
    closeModal.addEventListener("click", () => overlay.style.display = "none");
  }

  if(overlay){
    overlay.addEventListener("click", e => {
      if(e.target === overlay) overlay.style.display = "none";
    });
  }

  // Role selection toggle
  if(roleSelect){
    roleSelect.addEventListener("change", () => {
      roleForms.forEach(f => f.classList.remove("active"));
      const val = roleSelect.value;
      if(val){
        const el = document.querySelector(`.role-${val}`);
        if(el) el.classList.add("active");
      }
    });
  }
});
