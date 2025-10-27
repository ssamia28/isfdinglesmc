<?php
/*
 * 1. CONTROL DE ACCESO (EL "GUARDIA DE SEGURIDAD")
 */
include 'backend/control_acceso.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inicio - Profesorado de Ingles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Estilo del cuerpo */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #f5f7fa 100%);
            margin: 0;
            padding: 0;
        }

        /* Estilo del Header (movido de style.css) */
        .album-header {
            background: #469b97;
            color: white;
            padding: 1rem 0;
            margin-bottom: 1rem;
            border-radius: 0 0 1rem 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        /* Contenedor principal (el bloque blanco) */
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 24px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            border: 1px solid #e3eafc;
        }
        
        h1 {
            text-align: center;
            color: #2d3e50;
            margin-bottom: 32px;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 2px 8px rgba(44,62,80,0.07);
        }

        /* Corrección de la Grilla (para que esté centrada) */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .card-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #a8edea 70%, #fed6e3 90%);
            color: #2d3e50;
            text-decoration: none;
            text-align: center;
            font-size: 1.042rem;
            border-radius: 14px;
            padding: 30px 15px; 
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(44,62,80,0.07);
            transition: background 0.2s, box-shadow 0.2s, transform 0.2s, color 0.2s;
            border: 1px solid #b6ccfa;
            position: relative;
            overflow: hidden;
            z-index: 0;
            height: 100%;
        }
        .card-link:hover {
            background: linear-gradient(120deg, #b6ccfa 60%, #e3eafc 100%);
            box-shadow: 0 6px 24px rgba(44,62,80,0.13);
            transform: translateY(-4px) scale(1.03);
        }
    </style>
</head>
<body>

    <header class="album-header d-flex align-items-center justify-content-between px-4">
        <div class="d-flex align-items-center">
            <img src="imagenes/isfd mercedes.webp" alt="Logo" style="height:48px; width:48px; border-radius:50%; background:#fff; padding:4px; margin-right:16px;">
            <div>
                <h1 class="mb-0" style="font-size:2rem;">Profesorado de Ingles</h1>
                <p class="lead mb-0" style="font-size:1rem;">Su exito y aprendizaje comienza aca!</p>
            </div>
        </div>
        
        <div class="d-flex align-items-center">
            <div class="me-3" style="background: #ffffff; padding: 8px 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-shadow: none;">
                <div style="text-align: right;">
                    <span style="font-weight: 600; color: #2d3e50;"><?php echo $nombre_usuario; ?> <?php echo $apellido_usuario; ?></span>
                    <br>
                    <span style="font-size: 0.9em; color: #555;"><?php echo $nombre_rol_usuario; ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn btn-secondary">Cerrar Sesión</a>
        </div>
    </header>

    <div class="container">
        <div class="grid">
            <a class="card-link" href="https://drive.google.com/drive/folders/1BicyAAdslJ6ZC_n3gZa5S375QxRTkRJL?usp=drive_link" target="_blank">Curso Introductorio</a>
            <a class="card-link" href="https://drive.google.com/drive/folders/1hwyDXMwM4eFfJe8GtvBNxaezr6RN6-h0?usp=drive_link" target="_blank">Normativas</a>
            
            <a class="card-link" href="programas.php">Programas</a>
            
            <a class="card-link" href="https://drive.google.com/drive/folders/1gMwiFbRnZOWhqmymxG1uyMSBMQGXgz15?usp=drive_link" target="_blank">Avisos</a>
            <a class="card-link" href="https://drive.google.com/drive/folders/1Kwtw02eZbPx2J4Xj2o3aX4jZKfZyVU0G?usp=drive_link" target="_blank">English Library</a>
            <a class="card-link" href="httpsIAmSorry,IAmAnAIAndCannotAccessExternalWebsitesOrLocalFiles.">Horarios</a>
            <a class="card-link" href="https://drive.google.com/drive/folders/1FZvmh8Q2rmN92C-hHNHbOSI0w5-HrTMm?usp=drive_link" target="_blank">Cronograma Exámenes Finales</a>
            <a class="card-link" href="httpsIAmSorry,IAmAnAIAndCannotAccessExternalWebsitesOrLocalFiles.">Acompañamiento a las Trayectorias</a>
            
            <?php
            // Si el ID de Rol del usuario es 1 (Administrador)
            if ($id_rol_usuario == 1) {
                echo '<a class="card-link" href="panel_admin.php" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white;">';
                echo 'PANEL DE ADMINISTRADOR';
                echo '</a>';
            }
            
            // Si es Profesor (Rol ID = 2)
            if ($id_rol_usuario == 2) {
                echo '<a class="card-link" href="panel_profesor.php" style="background: linear-gradient(135deg, #28a745 0%, #1c7430 100%); color: white;">';
                echo 'PANEL DE PROFESOR';
                echo '</a>';
            }
            ?>
        </div>
    </div>
</body>
</html>