<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['id_doc'];
    $nombre = $_POST['nombre'];
    $apellidop = $_POST['ap_p'] ?? '';
    $apellidom = $_POST['ap_m'] ?? '';
    $especialidad= $_POST['especialidad'] ?? '';
    $rfc = $_POST['rfc'] ?? '';
    $usuario_tipo = $_POST['id_tu'];

    // Validar que no estén vacíos (opcional, puedes ampliar)
    if (empty($no_control) || empty($nombre) || empty($apellidop) || empty($apellidom) || empty($especialidad) || empty($rfc) || empty($usuario_tipo)) {
        header('Location: docentes.php?error=Todos los campos son obligatorios');
        exit;
    }

    $stmt = $conn->prepare("UPDATE docentes SET NOMBRE = ?, APELLIDO_P = ?, Apellido_M = ?, ESPECIALIDAD = ?, RFC = ?, ID_TU = ? WHERE ID_DOC = ?");
    $stmt->bind_param("sssssis", $nombre, $apellidop, $apellidom, $especialidad, $rfc, $usuario_tipo, $no_control);

    if ($stmt->execute()) {
        header('Location: docentes.php?success=Docente actualizado correctamente');
    } else {
        header('Location: docentes.php?error=Error al actualizar docente');
    }
    $stmt->close();
    $conn->close();
} else {
    header('Location: docentes.php');
}
?>
