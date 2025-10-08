<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['id_grupo'];
    $nombre = $_POST['nombre'] ?? '';
    $doc = $_POST['id_doc'] ?? '';

    // Validar que no estén vacíos (opcional, puedes ampliar)
    if (empty($no_control) || empty($nombre) || empty($doc)) {
        header('Location: grupos.php?error=Todos los campos son obligatorios');
        exit;
    }

    $stmt = $conn->prepare("UPDATE grupos SET NOMBRE = ?, ID_DOC = ? WHERE ID_GRUPO = ?");
    $stmt->bind_param("sii", $nombre, $doc, $no_control);

    if ($stmt->execute()) {
        header('Location: grupos.php?success=Grupo actualizado correctamente');
    } else {
        header('Location: grupos.php?error=Error al actualizar el grupo');
    }
    $stmt->close();
    $conn->close();
} else {
    header('Location: grupos.php');
}
?>
