<?php
require_once 'session.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$username  = $_SESSION["username"] ?? "Χρήστης";
$role_id   = (int)($_SESSION["role_id"] ?? 1);
$role_name = $_SESSION["role_name"] ?? ($role_id === 2 ? "Librarian" : "Member");

$menu_items = [
    ["href" => "books.php", "label" => "Κατάλογος Βιβλίων", "roles" => [1]],
    ["href" => "my_reservations.php", "label" => "Οι Κρατήσεις μου", "roles" => [1]],
    ["href" => "my_borrowings.php", "label" => "Οι Δανεισμοί μου", "roles" => [1]],
	["href" => "manage_books.php", "label" => "Διαχείριση Βιβλίων", "roles" => [2]],
	["href" => "manage_reservations.php", "label" => "Προβολή Κρατήσεων Μελών", "roles" => [2]],
    ["href" => "manage_loans.php", "label" => "Δανεισμοί & Επιστροφές", "roles" => [2]],
];

$allowed_menu = array_filter($menu_items, function ($item) use ($role_id) {
    return in_array($role_id, $item["roles"], true);
});
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Δημοτική Βιβλιοθήκη</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=12">
</head>
<body>
  <header class="topbar">
    <div>
      <strong>Δημοτική Βιβλιοθήκη</strong>
    </div>
    <nav>
      <span>Καλώς ήρθες, <strong><?= htmlspecialchars($username) ?></strong></span>
      <a href="index.php">Αρχική</a>
      <a href="logout.php">Αποσύνδεση</a>
    </nav>
  </header>

  <main class="container">
    <section class="card">
      <span class="section-kicker">Πίνακας Χρήστη</span>
      <h1>Dashboard</h1>
      <p>
        Καλώς ήρθες, <strong><?php echo htmlspecialchars($username); ?></strong>.
      </p>

      <h2>Μενού</h2>
      <ul class="menu-list">
        <?php foreach ($allowed_menu as $item): ?>
          <li>
            <a href="<?= htmlspecialchars($item["href"]) ?>">
              <?= htmlspecialchars($item["label"]) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </main>
</body>
</html>