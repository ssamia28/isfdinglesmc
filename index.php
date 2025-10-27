<?php
session_start();
// Si ya está logueado, que vaya directo a la vista principal
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: vista_principal.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }
        .login-container img {
            max-width: 100px;
            margin-bottom: 1.5rem;
        }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Importante para que el padding no rompa el ancho */
        }
        .login-container button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.2s;
        }
        .login-container button:hover {
            background: #0056b3;
        }
        .login-container p {
            margin-top: 1.5rem;
            font-size: 14px;
        }
        .login-container a {
            color: #007bff;
            text-decoration: none;
        }
        .login-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="imagenes/logo2.png" alt="isfd logo">

        <?php
        // Mostrar mensajes de error o éxito
        if (isset($_GET['error']) && $_GET['error'] == '1') {
            echo '<p style="color:red;">Email o contraseña incorrectos.</p>';
        }
        if (isset($_GET['exito']) && $_GET['exito'] == '1') {
            echo '<p style="color:green;">¡Registrado con éxito! Ya puedes ingresar.</p>';
        }
        ?>

        <form action="backend/login_procesar.php" method="POST">
            <input type="text" placeholder="Email" name="email" required>
            <input type="password" placeholder="Contraseña" name="pass" required>
            <button type="submit">Ingresar</button>
        </form>

        <p>¿No recordas tu cuenta? <a href="#">Ayuda</a></p>
        <p>¿No tienes una cuenta? <a href="registro.php">Registrarse</a></p>
    </div>
</body>
</html>