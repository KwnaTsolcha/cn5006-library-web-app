<?php
require_once 'session.php';
requireRole(2);

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ((int)($_SESSION["role_id"] ?? 0) !== 2) {
    http_response_code(403);
	
	$error = '';
    $success = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['token'] ?? null)) {
        $error = 'Μη έγκυρο αίτημα. Παρακαλώ ανανεώστε τη σελίδα.';
    } else {
        
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forbidden Action</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=12">
</head>
<body>
  <div class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="forbidden-title">
    <div class="modal-popup">
      <p class="section-kicker">HTTP 403</p>
      <h1 id="forbidden-title">Forbidden Action</h1>
      <p>Δεν έχετε εξουσιοδοτημένη πρόσβαση σε αυτή τη σελίδα.</p>
      <div class="card-actions">
        <a href="dashboard.php" class="btn primary">Επιστροφή στο Dashboard</a>
      </div>
    </div>
  </div>
</body>
</html>
<?php
    exit;
}

$username  = (string)($_SESSION["username"] ?? "Χρήστης");
$role_id   = (int)($_SESSION["role_id"] ?? 2);
$role_name = (string)($_SESSION["role_name"] ?? ($role_id === 2 ? "Librarian" : "Member"));

$reservations = [];
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Προβολή κρατήσεων μελών — Δημοτική Βιβλιοθήκη Ελευσίνας</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=6">
</head>
<body>
  <header class="topbar">
    <div>
      <a href="dashboard.php" class="brand-link">
        <strong>Δημοτική Βιβλιοθήκη</strong>
      </a>
    </div>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php">Αποσύνδεση</a>
    </nav>
  </header>

  <main class="container">
    <section class="card">
      <p class="section-kicker">
        <?= htmlspecialchars($role_name, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>
      </p>
      <h1>Προβολή κρατήσεων μελών</h1>

      <?php if (count($reservations) === 0): ?>
        <p>Αυτή η σελίδα λειτουργεί ως placeholder για το Α΄ Μέρος της εργασίας.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Μέλος</th>
                <th>Βιβλίο</th>
                <th>Ημερομηνία Κράτησης</th>
                <th>Κατάσταση</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($reservations as $res): ?>
                <tr>
                  <td><?= htmlspecialchars((string)$res["username"], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars((string)$res["title"], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars((string)$res["reservation_date"], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars((string)$res["status"], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

      <div class="card-actions">
        <a href="dashboard.php" class="btn">Επιστροφή στο Dashboard</a>
      </div>
    </section>
  </main>
</body>
</html>