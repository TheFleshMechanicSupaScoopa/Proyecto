<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['id_materia'];

    $stmt = $conn->prepare("DELETE FROM materias WHERE ID_MATERIA = ?");
    $stmt->bind_param("s", $no_control);

    if ($stmt->execute()) {
        header('Location: materias.php?success=materia eliminada correctamente');
    } else {
        header('Location: materias.php?error=Error al eliminar la materia');
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: materias.php');
}
?>
