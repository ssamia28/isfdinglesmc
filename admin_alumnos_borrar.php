<?php
/*
 * Archivo: admin_alumnos_borrar.php
 * Descripción: Elimina un alumno de la BD.
 */

// 1. Guardia de seguridad y conexión
include 'backend/control_acceso.php';
include 'backend/conexion.php';

// 2. Revisión de Rol: Solo Administradores (Rol ID = 1)
if ($id_rol_usuario != 1) {
    header("Location: vistas principal.php");
    exit;
}

try {
    if (isset($_GET['id'])) {
        $id_alumno = $_GET['id'];
        
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ? AND id_rol_fk = 3");
        $stmt->execute([$id_alumno]);
        
        header("Location: admin_alumnos.php?exito=borrado");
        exit;
        
    } else {
        throw new Exception("ID de alumno no especificado.");
    }

} catch (Exception $e) {
    header("Location: admin_alumnos.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>