<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['id_materia'];
    $nombre = $_POST['nombre'] ?? '';
    $doc = $_POST['id_doc'] ?? '';

    // Validar que no estén vacíos (opcional, puedes ampliar)
    if (empty($no_control) || empty($nombre) || empty($doc)) {
        header('Location: materias.php?error=Todos los campos son obligatorios');
        exit;
    }

    $stmt = $conn->prepare("UPDATE materias SET NOMBRE = ?, ID_DOC = ? WHERE ID_MATERIA = ?");
    $stmt->bind_param("sii", $nombre, $doc, $no_control);

    if ($stmt->execute()) {
        header('Location: materias.php?success=Materia actualizada correctamente');
    } else {
        header('Location: materias.php?error=Error al actualizar la materia');
    }
    $stmt->close();
    $conn->close();
} else {
    header('Location: materias.php');
}
?>
