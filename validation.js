document.addEventListener("DOMContentLoaded", function () {
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const userPattern = /^[a-zA-Z0-9_]{5,20}$/;
  const allowedCodes = ["MEMB2026", "LIBR2026"];

  // Έλεγχος φόρμας σύνδεσης (login.php)
  const loginForm = document.getElementById("login-form");
  if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
      const emailInput = document.getElementById("email");
      const passwordInput = document.getElementById("password");
      const emailVal = emailInput ? emailInput.value.trim() : "";
      const passVal = passwordInput ? passwordInput.value : "";

      if (!emailVal || !emailPattern.test(emailVal)) {
        event.preventDefault();
        alert("Παρακαλώ συμπληρώστε ένα έγκυρο email.");
        if (emailInput) emailInput.focus();
        return;
      }

      if (!passVal) {
        event.preventDefault();
        alert("Παρακαλώ συμπληρώστε το password.");
        if (passwordInput) passwordInput.focus();
      }
    });
  }

  // Έλεγχος φόρμας εγγραφής (register.php)
  const registerForm = document.getElementById("register-form");
  if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
      const usernameInput = document.getElementById("username");
      const emailInput = document.getElementById("email");
      const passwordInput = document.getElementById("password");
      const accessCodeInput = document.getElementById("access_code");

      const userVal = usernameInput ? usernameInput.value.trim() : "";
      const emailVal = emailInput ? emailInput.value.trim() : "";
      const passVal = passwordInput ? passwordInput.value : "";
      const codeVal = accessCodeInput ? accessCodeInput.value.trim() : "";

      if (!userVal) {
        event.preventDefault();
        alert("Παρακαλώ συμπληρώστε το username.");
        if (usernameInput) usernameInput.focus();
        return;
      }

      if (!userPattern.test(userVal)) {
        event.preventDefault();
        alert("Το username πρέπει να έχει 5-20 χαρακτήρες (λατινικά, αριθμούς).");
        if (usernameInput) usernameInput.focus();
        return;
      }

      if (!emailVal || !emailPattern.test(emailVal)) {
        event.preventDefault();
        alert("Παρακαλώ συμπληρώστε ένα έγκυρο email.");
        if (emailInput) emailInput.focus();
        return;
      }

      if (!passVal || passVal.length < 8) {
        event.preventDefault();
        alert("Το password πρέπει να έχει τουλάχιστον 8 χαρακτήρες.");
        if (passwordInput) passwordInput.focus();
        return;
      }

      if (!codeVal) {
        event.preventDefault();
        alert("Παρακαλώ συμπληρώστε τον ειδικό κωδικό εγγραφής.");
        if (accessCodeInput) accessCodeInput.focus();
        return;
      }

      if (!allowedCodes.includes(codeVal)) {
        event.preventDefault();
        alert("Ο ειδικός κωδικός εγγραφής δεν είναι έγκυρος.");
        if (accessCodeInput) accessCodeInput.focus();
      }
    });
  }
});