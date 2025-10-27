<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrate</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .register-container {
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            box-sizing: border-box;
        }
        .register-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }
        .register-container label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .register-container input[type="text"],
        .register-container input[type="email"],
        .register-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .register-container button {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.2s;
        }
        .register-container button:hover {
            background: #218838;
        }
        .register-container p {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 14px;
        }
        .register-container a {
            color: #007bff;
            text-decoration: none;
        }
        .register-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Registro de Usuario</h2>

        <?php
        if (isset($_GET['error'])) {
            if ($_GET['error'] == 'email') {
                echo '<p style="color:red; text-align:center;">Ese email ya está registrado.</p>';
            }
            if ($_GET['error'] == 'campos') {
                echo '<p style="color:red; text-align:center;">Por favor, completa todos los campos.</p>';
            }
        }
        ?>
        
        <form action="backend/registro_procesar.php" method="POST">
            <label for="username">Nombre:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" required>
            
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes una cuenta? <a href="index.php">Inicia sesión aquí</a>.</p>
    </div>
</body>
</html>