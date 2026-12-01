<?php
require_once 'session.php';

//Τερματίζει με ασφάλεια την τρέχουσα συνεδρία (session) του χρήστη.
 
function destroyUserSession(): void
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}

destroyUserSession();

header("Location: index.php");
exit;