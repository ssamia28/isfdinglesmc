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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programas - Profesorado de Inglés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* --- ESTILOS UNIFICADOS (COMO INDEX.HTML) --- */
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #f5f7fa 100%);
            margin: 0;
            padding: 0;
        }
        .album-header {
            background: #469b97;
            color: white;
            padding: 1rem 0;
            margin-bottom: 1rem;
            border-radius: 0 0 1rem 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }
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

    <div class="container">
        <div class="grid">
            
            <a href="album1.php" class="card-link">First Year</a>
            <a href="album2.php" class="card-link">Second Year</a>
            <a href="album3.php" class="card-link">Third Year</a>

            <a href="vista_principal.php" class="card-link" style="background: linear-gradient(135deg, #f8f9fa 70%, #e9ecef 90%); border-color: #ced4da;">
                Volver al inicio
            </a>
            
        </div>
    </div>
</body>
</html>