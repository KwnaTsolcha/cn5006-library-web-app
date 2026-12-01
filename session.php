<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "library_app";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης με τη βάση δεδομένων: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Εμφανίζει την σελίδα HTTP 403 Forbidden και τερματίζει.
 
function renderForbiddenModal(): void
{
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

// Ελέγχει αν ο χρήστης είναι συνδεδεμένος και αν έχει τον απαιτούμενο ρόλο για πρόσβαση.
 
 
function requireRole(int $allowedRoleId): void
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }

    if ((int)($_SESSION["role_id"] ?? 0) !== $allowedRoleId) {
        renderForbiddenModal();
    }
}

// Διαχείριση της αυθεντικοποίησης και της εγγραφής των χρηστών.
 
class AuthService
{
    
    private mysqli $conn;

    //Έγκυροι κωδικοί εγγραφής ανά ρόλο.
	
    private array $accessRoles = [
        "MEMB2026" => [
            "role_id" => 1,
            "label"   => "Μέλος",
        ],
        "LIBR2026" => [
            "role_id" => 2,
            "label"   => "Βιβλιοθηκονόμος",
        ],
    ];

   
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Πραγματοποιεί την σύνδεση χρήστη με email και κωδικό πρόσβασης.
     *
     * @param string $email --> Διεύθυνση email χρήστη.
     * @param string $password --> Κωδικός πρόσβασης σε απλό κείμενο.
     */
    public function login(string $email, string $password): array
    {
        $cleanEmail = trim($email);

        if ($cleanEmail === "" || $password === "") {
            return ["success" => false, "message" => "Συμπληρώστε email και κωδικό."];
        }

        if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            return ["success" => false, "message" => "Παρακαλώ εισάγετε μια έγκυρη διεύθυνση email."];
        }
        // Προετοιμασία parameterized query για ανάκτηση χρήστη και ρόλου.
        $stmt = $this->conn->prepare(
            "SELECT u.user_id, u.username, u.password, u.role_id, r.role_name
             FROM Users u
             JOIN Roles r ON u.role_id = r.role_id
             WHERE u.email = ?
             LIMIT 1"
        );
		//Σύνδεση παραμέτρου email ως string
        $stmt->bind_param("s", $cleanEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        //Έλεγχος κωδικού με password_verify και ανανέωση session id μετά το login
        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $allowedSessionKeys = array_flip(["user_id", "username", "role_id", "role_name"]);
            $_SESSION = array_intersect_key($user, $allowedSessionKeys);

            return ["success" => true, "message" => ""];
        }

        return ["success" => false, "message" => "Λάθος email ή κωδικός πρόσβασης."];
    }

    // Καταχωρεί νέο χρήστη (Μέλος ή Βιβλιοθηκονόμο) μετά από ελέγχους εγκυρότητας.
     
    public function register(array $input, string $postedToken, string $sessionToken): array
    {
        $errors = [];

        //Έλεγχος CSRF token με σταθερό χρόνο σύγκρισης
        if (!hash_equals($sessionToken, $postedToken)) {
            $errors[] = "Μη έγκυρο αίτημα. Aνανεώστε τη σελίδα και δοκιμάστε ξανά.";
        }

        $username   = trim((string)($input["username"] ?? ""));
        $email      = trim((string)($input["email"] ?? ""));
        $password   = (string)($input["password"] ?? "");
        $accessCode = trim((string)($input["access_code"] ?? ""));

        $matchedRole = $this->accessRoles[$accessCode] ?? null;

        if ($username === "" || $email === "" || $password === "" || $accessCode === "") {
            $errors[] = "Συμπλήρωσε όλα τα πεδία, συμπεριλαμβανομένου του ειδικού κωδικού εγγραφής.";
        }

        if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Μη έγκυρη διεύθυνση email.";
        }

        if ($username !== "" && !preg_match("/^[a-zA-Z0-9_]{5,20}$/", $username)) {
            $errors[] = "Username: 5-20 λατινικά, αριθμοί, _.";
        }

        if ($password !== "" && strlen($password) < 8) {
            $errors[] = "Τουλάχιστον 8 χαρακτήρες.";
        }

        if ($accessCode !== "" && $matchedRole === null) {
            $errors[] = "O ειδικός κωδικός εγγραφής δεν είναι έγκυρος.";
        }

        if (!empty($errors)) {
            return ["success" => false, "message" => "", "errors" => $errors];
        }

        //Έλεγχος αν το email χρησιμοποιείται ήδη 
        $check = $this->conn->prepare("SELECT user_id FROM Users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $check->close();
            return [
                "success" => false,
                "message" => "",
                "errors"  => ["To email χρησιμοποιείται ήδη."],
            ];
        }
        $check->close();

        //Κρυπτογράφηση κωδικού με hash και αντιστοίχιση role_id
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $roleId = (int)$matchedRole["role_id"];
        $roleLabel = (string)$matchedRole["label"];

        $stmt = $this->conn->prepare(
            "INSERT INTO Users (username, password, email, role_id) VALUES (?, ?, ?, ?)"
        );
		
        $stmt->bind_param("sssi", $username, $hashedPassword, $email, $roleId);
         
		// Εκτέλεση εγγραφής και ανανέωση του CSRF token σε περίπτωση επιτυχίας 
        if ($stmt->execute()) {
            $stmt->close();
            $_SESSION['token'] = bin2hex(random_bytes(32));
            return [
                "success" => true,
                "message" => "Η εγγραφή ολοκληρώθηκε επιτυχώς ως {$roleLabel}! Μπορείς να συνδεθείς.",
                "errors"  => [],
            ];
        }

        // Καταγραφή σφάλματος βάσης αν αποτύχει η εκτέλεση του INSERT
        $dbError = $this->conn->error;
        $stmt->close();

        return [
            "success" => false,
            "message" => "",
            "errors"  => ["Σφάλμα κατά την εγγραφή: " . $dbError],
        ];
    }
}