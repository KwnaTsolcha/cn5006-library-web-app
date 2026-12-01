<?php
require_once 'session.php';
requireRole(1);

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ((int)($_SESSION["role_id"] ?? 0) !== 1) {
    http_response_code(403);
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
  <link rel="stylesheet" href="style.css?v=6">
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

//Ανάκτηση στοιχείων χρήστη από το session
$username  = (string)($_SESSION["username"] ?? "Χρήστης");
$role_id   = (int)($_SESSION["role_id"] ?? 1);
$role_name = (string)($_SESSION["role_name"] ?? ($role_id === 2 ? "Librarian" : "Member"));


$sql = "SELECT book_id, title, author, ISBN, published_date, book_status FROM Books ORDER BY title ASC";
$result = $conn->query($sql);

$books = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Κατάλογος Βιβλίων — Δημοτική Βιβλιοθήκη Ελευσίνας</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=12">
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
	    <?php echo htmlspecialchars($role_name, ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>
       </p>
       
      <h1>Κατάλογος Βιβλίων</h1>

      <?php if (count($books) === 0): ?>
        <p>Δεν υπάρχουν ακόμη βιβλία στη βάση δεδομένων.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Τίτλος</th>
                <th>Συγγραφέας</th>
                <th>ISBN</th>
				<th>Ημερομηνία Έκδοσης</th>
                <th>Κατάσταση</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($books as $book): ?>
                <tr>
                  <td><?php echo htmlspecialchars((string)$book["title"], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string)$book["author"], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string)($book["ISBN"] ?? "-"), ENT_QUOTES, 'UTF-8'); ?></td>
				  <td><?php echo htmlspecialchars((string)($book["published_date"] ?? "-"), ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string)$book["book_status"], ENT_QUOTES, 'UTF-8'); ?></td>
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