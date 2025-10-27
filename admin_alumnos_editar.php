<?php
/*
 * Archivo: admin_alumnos.php
 * Descripción: Muestra la lista de alumnos (Rol 3)
 */

// 1. Guardia de seguridad y conexión
include 'backend/control_acceso.php';
include 'backend/conexion.php';

// 2. Revisión de Rol: Solo Administradores (Rol ID = 1)
if ($id_rol_usuario != 1) {
    header("Location: vistas principal.php");
    exit;
}

// 3. Consultar la base de datos
try {
    // Seleccionamos solo usuarios que tengan el rol 3 (Estudiante)
    $stmt = $pdo->prepare("SELECT id_usuario, nombre, apellido, email 
                           FROM usuarios 
                           WHERE id_rol_fk = 3 
                           ORDER BY apellido, nombre");
    $stmt->execute();
    $alumnos = $stmt->fetchAll();

} catch (PDOException $e) {
    $error_msg = "Error al cargar la lista de alumnos: " . $e->getMessage();
    $alumnos = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Alumnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        // Función de confirmación para borrar
        function confirmarBorrado(id) {
            if (confirm("¿Estás seguro de que quieres eliminar a este alumno? Esta acción no se puede deshacer.")) {
                window.location.href = "admin_alumnos_borrar.php?id=" + id;
            }
        }
    </script>
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="display-5">Gestionar Alumnos</h1>
            <a href="panel_admin.php" class="btn btn-secondary">&laquo; Volver al Panel</a>
        </div>

        <?php
        // Mostrar mensajes de éxito o error
        if (isset($_GET['exito']) && $_GET['exito'] == 1) {
            echo '<div class="alert alert-success">Alumno actualizado correctamente.</div>';
        }
        if (isset($_GET['exito']) && $_GET['exito'] == 'borrado') {
            echo '<div class="alert alert-success">Alumno eliminado correctamente.</div>';
        }
        if (isset($error_msg)) {
            echo '<div class="alert alert-danger">' . $error_msg . '</div>';
        }
        ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Apellido</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($alumnos)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No hay alumnos registrados.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($alumnos as $alumno): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($alumno['apellido']); ?></td>
                                        <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($alumno['email']); ?></td>
                                        <td class="text-end">
                                            <a href="admin_alumnos_editar.php?id=<?php echo $alumno['id_usuario']; ?>" class="btn btn-primary btn-sm">
                                                Modificar
                                            </a>
                                            <button onclick="confirmarBorrado(<?php echo $alumno['id_usuario']; ?>)" class="btn btn-danger btn-sm">
                                                Borrar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>