<?php
require_once 'session.php';

// Έλεγχος αν ο επισκέπτης είναι συνδεδεμένος και ανάκτηση του username
$is_logged_in = isset($_SESSION["user_id"]);
$username     =$_SESSION["username"] ?? "";
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Δημοτική Βιβλιοθήκη — Αρχική</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=12">

  
  <link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    crossorigin=""
  />
</head>
<body>
  <header class="topbar">
    <div>
      <strong>Δημοτική Βιβλιοθήκη</strong>
    </div>
    <nav>
      <?php if ($is_logged_in): ?>
        <span>Καλώς ήρθες, <strong><?= htmlspecialchars($username) ?></strong></span>
        <a href="dashboard.php" class="primary">Dashboard</a>
        <a href="logout.php">Αποσύνδεση</a>
      <?php else: ?>
        <a href="login.php" class="primary">Σύνδεση</a>
        <a href="register.php">Εγγραφή</a>
      <?php endif; ?>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-grid">
      <figure class="hero-photo-left">
        <img src="pictures/books.jpg" alt="Βιβλίο που ακουμπά πάνω σε στοίβα βιβλίων">
        <figcaption class="source">
          Source:
          <a href="https://unsplash.com/photos/an-open-book-sitting-on-top-of-a-stack-of-books-xT6j94kM_lE" target="_blank" rel="noopener noreferrer">Unsplash</a>
          (Free license)
        </figcaption>
      </figure>

      <div class="hero-text">
        <span class="hero-kicker">Δημοτική Βιβλιοθήκη Ελευσίνας</span>
        <h1>Ένας ανοιχτός χώρος ανάγνωσης και συνάντησης</h1>
        <p class="hero-l">
          Η Δημοτική Βιβλιοθήκη Ελευσίνας αποτελεί ένα σημαντικό χώρο γνώσης, ενημέρωσης
		  και πολιτισμού για την τοπική κοινωνία. Διαθέτει μια πλούσια συλλογή βιβλίων που 
		  περιλαμβάνει ξένη και ελληνική λογοτεχνία, ιστορικά και επιστημονικά συγγράμματα,
		  καθώς και παιδικά βιβλία με συνεχή ανανέωση των τίτλων της.
        </p>
        <p>
          Οι επισκέπτες της βιβλιοθήκης μπορούν να απολαύσουν ένα ήρεμο περιβάλλον για ανάγνωση
		  και μελέτη, ενώ παράλληλα ανά διαστήματα έχουν την δυνατότητα να συμμετέχουν 
		  σε διάφορες πολιτιστικές και εκπαιδευτικές δραστηριότητες για όλες τις ηλικίες.

        </p>
        <p>
          Μέσω της ηλεκτρονικής πλατφόρμας της βιβλιοθήκης, οι χρήστες έχουν την δυνατότητα,
		  αφού δημιουργήσουν τον προσωπικό τους λογαριασμό, να αναζητούν βιβλία από τον κατάλογο,
		  να ελέγχουν τη διαθεσιμότητα τους και να προγραμματίζουν τις κρατήσεις τους και τους δανεισμούς τους.
        </p>
      </div>

      <aside class="info-card hero-news-card" aria-labelledby="news-heading">
        <h2 id="news-heading">Νέα & Ανακοινώσεις</h2>
        <div class="news-scroll-area">
          <ul class="info-list">
            <li>
              <span class="info-label">Συλλογή</span>
              <span class="info-value">
                <strong>Νέες προσθήκες λογοτεχνίας και δοκιμίων:</strong>  Νέα βιβλία ελληνικής και μεταφρασμένης πεζογραφίας,
				καθώς και τίτλοι ιστορίας και πολιτισμού, έχουν ήδη ταξινομηθεί και διατίθενται προς δανεισμό.
              </span>
            </li>
            <li>
              <span class="info-label">Δράσεις</span>
              <span class="info-value">
                <strong>Συναντήσεις Λέσχης Ανάγνωσης:</strong>  Κάθε μήνα επιλέγεται ένα βιβλίο για ανοιχτή συζήτηση στο χώρο
				της βιβλιοθήκης, με ελεύθερη συμμετοχή για όσους αγαπούν το διάβασμα.
              </span>
            </li>
            <li>
              <span class="info-label">Παιδικό Τμήμα</span>
              <span class="info-value">
                <strong>Αφηγήσεις και δημιουργικά εργαστήρια:</strong> Το παιδικό τμήμα οργανώνει τακτικές δράσεις
				φιλαναγνωσίας για παιδιά δημοτικού και προσχολικής ηλικίας με τη συνοδεία γονέων
              </span>
            </li>
            <li>
              <span class="info-label">Εκδηλώσεις</span>
              <span class="info-value">
                <strong>Αφιέρωμα στην τοπική ιστορία της Ελευσίνας:</strong> Την επόμενη Τετάρτη
                φιλοξενούμε ομιλία και έκθεση αρχειακού υλικού για την ιστορική διαδρομή της πόλης μας.
              </span>
            </li>
            <li>
              <span class="info-label">Αναγνωστήριο</span>
              <span class="info-value">
                <strong>Χώρος μελέτης και ελεύθερο Wi-Fi:</strong> Το αναγνωστήριό μας
                διαθέτει ήσυχους πάγκους εργασίας και μελέτης καθ’ όλη τη διάρκεια του ωραρίου λειτουργίας.
              </span>
            </li>
          </ul>
        </div>
      </aside>
    </div>
  </section>

  <main class="container">
    <section class="library-showcase" aria-label="Χώροι Βιβλιοθήκης">
      <figure class="library-showcase-figure">
        <img src="pictures/library2.jpg" alt="Βιβλιοθήκη με ξύλινα ράφια και πλούσια συλλογή βιβλίων">
        <figcaption class="source">
          Source:
          <a href="https://unsplash.com/photos/shallow-focus-photography-of-bookshelfs-ggeZ9oyI-PE" target="_blank" rel="noopener noreferrer">Unsplash</a>
          (Free license)
        </figcaption>
      </figure>
    </section>

    <section class="map-section">
      <div class="map-card">
        <h2>Πού θα μας βρείτε</h2>
        <div id="library-map"></div>
      </div>

      <aside class="info-card">
        <h2>Επικοινωνία & Ωράριο</h2>
        <ul class="info-list">
          <li>
            <span class="info-label">Διεύθυνση</span>
            <span class="info-value">Παγκάλου και Κίμωνος 11, Ελευσίνα 192 00.</span>
          </li>
          <li>
            <span class="info-label">Τηλέφωνα</span>
            <span class="info-value">Γραμματεία: <a href="tel:+30210555556">210 555556</a>,<br>Δανειστικό Τμήμα: <a href="tel:+30210555555">210 555555</a></span>
          </li>
          <li>
            <span class="info-label">Email</span>
            <span class="info-value"><a href="mailto:dimotikieleu@library.gr">dimotikieleu@library.gr</a></span>
          </li>
          <li>
            <span class="info-label">Ώρες Λειτουργίας</span>
            <span class="info-value">Δευτέρα – Παρασκευή: 08:30 – 20:00<br>Σάββατο: 09:00 – 15:00<br>Κυριακή: Κλειστά</span>
          </li>
        </ul>
      </aside>
    </section>
  </main>


  <footer class="site-footer">
    <div class="footer-inner">
      <div>
        <strong>Δημοτική Βιβλιοθήκη Ελευσίνας</strong>
        <p>Παγκάλου και Κίμωνος 11, 192 00 Ελευσίνα · <a href="mailto:dimotikieleu@library.gr">dimotikieleu@library.gr</a></p>
      </div>
      <div class="footer-meta">
        <span>Χάρτες: &copy; OpenStreetMap contributors</span>
      </div>
    </div>
  </footer>

  <script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    crossorigin=""
  ></script>
  <script>
    // Συντεταγμένες Δημοτικής Βιβλιοθήκης Ελευσίνας
    const lat = 38.03971;
    const lng = 23.53981;

    // Δημιουργία χάρτη με κέντρο τη βιβλιοθήκη
    const map = L.map("library-map").setView([lat, lng], 15);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
      attribution: "&copy; OpenStreetMap contributors"
    }).addTo(map);

    // Τοποθέτηση δείκτη με αναδυομενο παράθυρο διεύθυνσης
    L.marker([lat, lng])
      .addTo(map)
      .bindPopup("<strong>Δημοτική Βιβλιοθήκη Ελευσίνας</strong><br>Παγκάλου &amp; Κίμωνος 11")
      .openPopup();
  </script>
</body>
</html>
