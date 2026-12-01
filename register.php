<?php
// Φόρτωση session και σύνδεσης βάσης ($conn).
require_once 'session.php';

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$authService = new AuthService($conn);
$message    = "";
$errors     = [];
$is_success = false;
$username   = "";
$email      = "";

// Επεξεργασία υποβολής της φόρμας εγγραφής
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
     
	// Εκτέλεση ελέγχων εγκυρότητας και καταχώριση χρήστη μέσω του AuthService
    $result = $authService->register(
        $_POST,
        (string)($_POST['token'] ?? ''),
        (string)($_SESSION['token'] ?? '')
    );

    $is_success = $result["success"];
    $message    = $result["message"];
    $errors     = $result["errors"];

    if ($is_success) {
        $username = "";
        $email    = "";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Εγγραφή — Δημοτική Βιβλιοθήκη Ελευσίνας</title>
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
    <section class="auth-card" aria-labelledby="register-heading">
      <p class="auth-welcome">
        Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη Ελευσίνας.<br/> Συμπληρώστε τα στοιχεία σας για τη δημιουργία λογαριασμού.
      </p>

      <h1 id="register-heading">Εγγραφή</h1>

      <?php if ($is_success && $message !== ""): ?>
        <div class="alert-success" role="alert">
          <?= htmlspecialchars($message) ?>
        </div>
      <?php elseif (!empty($errors)): ?>
        <div class="alert-error" role="alert">
          <?php foreach ($errors as $err): ?>
            <div><?= htmlspecialchars($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form id="register-form" method="post" action="register.php" novalidate>
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'] ?? '') ?>">

        <div class="form-group">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            value="<?= htmlspecialchars($username ?? '') ?>"
            placeholder="Εισάγετε username (5-20 λατινικά, αριθμοί)"
            required
            autocomplete="username"
          >
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email ?? '') ?>"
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
            placeholder="Εισάγετε τον κωδικό σας(τουλάχιστον 8 χαρακτήρες)"
            required
            autocomplete="new-password"
          >
        </div>

        <div class="form-group">
          <label for="access_code">Ειδικός κωδικός εγγραφής</label>
          <input
            type="text"
            id="access_code"
            name="access_code"
            placeholder="Εισάγετε τον ειδικό κωδικό εγγραφής"
            required
            autocomplete="off"
          >
        </div>

        <button type="submit" class="btn primary auth-submit">Εγγραφή</button>
      </form>

      <p class="auth-switch">
        Έχεις ήδη λογαριασμό; <br/> <a href="login.php">Συνδέσου εδώ!</a>
      </p>
    </section>
  </main>

  <script>
    //Έλεγχος εγκυρότητας πριν την αποστολή της φόρμας
    (function () {
      const form = document.getElementById("register-form");
      const usernameInput = document.getElementById("username");
      const emailInput = document.getElementById("email");
      const passwordInput = document.getElementById("password");
      const accessCodeInput = document.getElementById("access_code");

      form.addEventListener("submit", function (event) {
        const userVal = usernameInput.value.trim();
        const emailVal = emailInput.value.trim();
        const passVal = passwordInput.value;
        const codeVal = accessCodeInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const userPattern = /^[a-zA-Z0-9_]{5,20}$/;
        const allowedCodes = ["MEMB2026", "LIBR2026"];

        if (!userVal) {
          event.preventDefault();
          alert("Παρακαλώ συμπληρώστε το username.");
          usernameInput.focus();
          return;
        }

        if (!userPattern.test(userVal)) {
          event.preventDefault();
          alert("Το username πρέπει να έχει 5-20 χαρακτήρες (λατινικά, αριθμούς).");
          usernameInput.focus();
          return;
        }

        if (!emailVal || !emailPattern.test(emailVal)) {
          event.preventDefault();
          alert("Παρακαλώ συμπληρώστε ένα έγκυρο email.");
          emailInput.focus();
          return;
        }

        if (!passVal || passVal.length < 8) {
          event.preventDefault();
          alert("Το password πρέπει να έχει τουλάχιστον 8 χαρακτήρες.");
          passwordInput.focus();
          return;
        }

        if (!codeVal) {
          event.preventDefault();
          alert("Παρακαλώ συμπληρώστε τον ειδικό κωδικό εγγραφής.");
          accessCodeInput.focus();
          return;
        }

        if (!allowedCodes.includes(codeVal)) {
          event.preventDefault();
          alert("Ο ειδικός κωδικός εγγραφής δεν είναι έγκυρος.");
          accessCodeInput.focus();
        }
      });
    })();
  </script>
</body>
</html>