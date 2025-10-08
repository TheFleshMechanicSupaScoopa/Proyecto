<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['no_control'];

    $stmt = $conn->prepare("DELETE FROM alumnos WHERE NO_CONTROL = ?");
    $stmt->bind_param("s", $no_control);

    if ($stmt->execute()) {
        header('Location: alumnos.php?success=alumno eliminado correctamente');
    } else {
        header('Location: alumnos.php?error=Error al eliminar alumno');
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: alumnos.php');
}
?>
