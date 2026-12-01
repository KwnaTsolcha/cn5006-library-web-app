<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "library_app";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

/* Δημιουργεί τη βάση δεδομένων, όλους τους πίνακες, τα primary και foreign keys και κάνει τον αρχικό διαχωρισμό των δύο ρόλων (member & librarian).
*/
function initializeLibraryDatabase(mysqli $conn, string $dbname): void
{
    $queries = [
        "CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
        "USE `{$dbname}`",
        "CREATE TABLE IF NOT EXISTS Roles (
            role_id   INT(9) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            role_name VARCHAR(50) NOT NULL UNIQUE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        "INSERT INTO Roles (role_id, role_name) VALUES
            (1, 'Member'),
            (2, 'Librarian')
         ON DUPLICATE KEY UPDATE role_name = VALUES(role_name)",
        "CREATE TABLE IF NOT EXISTS Users (
            user_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL,
            password VARCHAR(255) NOT NULL,
            email    VARCHAR(70) NOT NULL UNIQUE,
            role_id  INT(9) UNSIGNED NOT NULL,
            CONSTRAINT users_roles
                FOREIGN KEY (role_id) REFERENCES Roles(role_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        "CREATE TABLE IF NOT EXISTS Books (
            book_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title          VARCHAR(200) NOT NULL,
            author         VARCHAR(100) NOT NULL,
            published_date DATE DEFAULT NULL,
            ISBN           VARCHAR(40) DEFAULT NULL,
            book_status    ENUM('Available', 'Reserved', 'Borrowed') NOT NULL DEFAULT 'Available'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        "CREATE TABLE IF NOT EXISTS Reservations (
            reservation_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            reservation_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            status           ENUM('Active', 'Cancelled', 'Completed') NOT NULL DEFAULT 'Active',
            user_id          INT UNSIGNED NOT NULL,
            book_id          INT UNSIGNED NOT NULL,
            CONSTRAINT reservations_users
                FOREIGN KEY (user_id) REFERENCES Users(user_id)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT reservations_books
                FOREIGN KEY (book_id) REFERENCES Books(book_id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        "CREATE TABLE IF NOT EXISTS Borrowings (
            borrowing_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            borrow_date  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            due_date     DATE DEFAULT NULL,
            return_date  DATE DEFAULT NULL,
            status       ENUM('Active', 'Returned') NOT NULL DEFAULT 'Active',
            user_id      INT UNSIGNED NOT NULL,
            book_id      INT UNSIGNED NOT NULL,
            CONSTRAINT borrowings_users
                FOREIGN KEY (user_id) REFERENCES Users(user_id)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT borrowings_books
                FOREIGN KEY (book_id) REFERENCES Books(book_id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];

    foreach ($queries as $index => $sql) {
        if (!$conn->query($sql)) {
            echo "Σφάλμα στο ερώτημα #" . ($index + 1) . ": " . $conn->error . "<br>";
            return;
        }
    }

    echo "Η βάση δεδομένων δημιουργήθηκε με επιτυχία!";
}

initializeLibraryDatabase($conn, $dbname);
$conn->close();