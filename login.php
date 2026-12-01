<?php
require_once 'session.php';

$authService = new AuthService($conn);
$message = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $result = $authService->login($email, $password);
    if ($result["success"]) {
        header("Location: dashboard.php");
        exit;
    }

    $message = $result["message"];
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Σύνδεση — Δημοτική Βιβλιοθήκη Ελευσίνας</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=6">
</head>
<body>
  <header class="topbar">
    <div>
      <a href="index.php" class="brand-link">
        <strong>Δημοτική Βιβλιοθήκη</strong>
      </a>
    </div>
  </header>

  <main class="auth-wrapper">
    <section class="auth-card" aria-labelledby="login-heading">
      <p class="auth-welcome">
        Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη Ελευσίνας. <br/> Παρακαλώ καταχωρήστε τα στοιχεία σύνδεσης.
      </p>

      <h1 id="login-heading">Σύνδεση</h1>

      <?php if ($message !== ""): ?>
        <div class="alert-error" role="alert"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <form id="login-form" method="post" action="login.php" novalidate>
        <div class="form-group">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
            placeholder="Εισάγετε το email σας"
            required
            autocomplete="email"
          >
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Εισάγετε τον κωδικό σας"
            required
            autocomplete="current-password"
          >
        </div>

        <button type="submit" class="btn primary auth-submit">Σύνδεση</button>
      </form>

      <p class="auth-switch">
        Δεν έχεις λογαριασμό; <br/> <a href="register.php">Κάνε τώρα την εγγραφή σου!</a>
      </p>
    </section>
  </main>

  <script>
    (function () {
      const form = document.getElementById("login-form");
      const emailInput = document.getElementById("email");
      const passwordInput = document.getElementById("password");

      form.addEventListener("submit", function (event) {
        const emailVal = emailInput.value.trim();
        const passVal = passwordInput.value;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailVal || !emailPattern.test(emailVal)) {
          event.preventDefault();
          alert("Παρακαλώ συμπληρώστε ένα έγκυρο email.");
          emailInput.focus();
          return;
        }

        if (!passVal) {
          event.preventDefault();
          alert("Παρακαλώ συμπληρώστε το password.");
          passwordInput.focus();
        }
      });
    })();
  </script>
</body>
</html>