<?php
/*
 * Archivo: logout.php
 * Destruye la sesión del usuario y lo redirige al login.
 */

session_start();

// 1. Destruir todas las variables de sesión
$_SESSION = array();

// 2. Borrar la cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Finalmente, destruir la sesión
session_destroy();

// 4. Redirigir al login
header("Location: index.php");
exit;
?>