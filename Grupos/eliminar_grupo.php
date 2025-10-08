<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['id_grupo'];

    $stmt = $conn->prepare("DELETE FROM grupos WHERE ID_GRUPO = ?");
    $stmt->bind_param("s", $no_control);

    if ($stmt->execute()) {
        header('Location: grupos.php?success=grupo eliminado correctamente');
    } else {
        header('Location: grupos.php?error=Error al eliminar grupo');
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: grupos.php');
}
?>
