<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['id_doc'];

    $stmt = $conn->prepare("DELETE FROM docentes WHERE ID_DOC = ?");
    $stmt->bind_param("s", $no_control);

    if ($stmt->execute()) {
        header('Location: docentes.php?success=Docente eliminado correctamente');
    } else {
        header('Location: docentes.php?error=Error al eliminar docente');
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: docentes.php');
}
?>
