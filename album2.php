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
    <title>Segundo Año</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Estilos de tu style.css */
        body {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            padding-bottom: 60px; /* (Espacio para el footer) */
        }
        .album-header {
            background: #469b97;
            color: white;
            padding: 1rem 0;
            margin-bottom: 1rem;
            border-radius: 0 0 1rem 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }
        /* Estilo 'a' modificado para que no afecte a los botones */
        .card a {
            color: #fff;
            text-decoration: none;
        }
        .card-img-top {
            object-fit: cover;
            height: 200px;
        }
        .card {
            box-shadow: 0 4px 16px 0 rgba(255,255,255,0.5);
            border: none;
            border-radius: 1rem;
            transition: transform 0.2s;
            color: white;
            background-color: #469b97;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }
        .card:hover {
            transform: translateY(-5px) scale(1.03);
        }
        footer {
            background: #469b97;
            color: white;
            padding: 1rem;
            text-align: center;
            margin-top: 2rem;
            /* (Modificado para que se quede abajo) */
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header class="album-header d-flex align-items-center justify-content-between px-4">
        <div class="d-flex align-items-center">
            <img src="imagenes/isfd mercedes.webp" alt="Logo" style="height:48px; width:48px; border-radius:50%; background:#fff; padding:4px; margin-right:16px;">
            <div>
                <h1 class="mb-0" style="font-size:2rem;">Segundo Año</h1>
                <p class="lead mb-0" style="font-size:1rem;">Programas de Materias</p>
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
    
    <main class="container">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
            
            <div class="col">
                <div class="card">
                    <img src="imagenes/image.png" class="card-img-top" alt="Materia">
                    <div class="card-body">
                        <h5 class="card-title"><a href="https://drive.google.com/..." target="_blank">Lengua Inglesa I</a></h5>
                        <h6 class="card-title"><a href="https://drive.google.com/..." target="_blank">Material de lectura</a></h6> 
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <img src="imagenes/image.png" class="card-img-top" alt="Materia">
                    <div class="card-body">
                        <h5 class="card-title"><a href="https://drive.google.com/..." target="_blank">Practica Docente I</a></h5>
                    </div>
                </div>
            </div>
            </div>
    </main>
    
    <footer>
        &copy; 2025 ISFD Mercedes - Todos los derechos reservados.
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>