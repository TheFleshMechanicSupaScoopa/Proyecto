<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_control = $_POST['no_control'];
    $nombre = $_POST['nombre'] ?? '';
    $apellidop = $_POST['ap_p'] ?? '';
    $apellidom = $_POST['ap_m'] ?? '';
    $grupo = $_POST['id_grupo'] ?? '';
    $curp = $_POST['curp'] ?? '';
    $materia = $_POST['id_materia'] ?? '';
    $usuario_tipo = $_POST['id_tu'] ?? '';

    // Validar que no estén vacíos (opcional, puedes ampliar)
    if (empty($no_control) || empty($nombre) || empty($apellidop) || empty($apellidom) || empty($grupo) || empty($curp) || empty($materia) || empty($usuario_tipo)) {
        header('Location: grupos.php?error=Todos los campos son obligatorios');
        exit;
    }

    $stmt = $conn->prepare("UPDATE alumnos SET NOMBRE = ?, APELLIDO_P = ?, Apellido_M = ?, ID_GRUPO = ?, CURP = ?, ID_MATERIA = ?, ID_TU = ? WHERE NO_CONTROL = ?");
    $stmt->bind_param("sssisiis", $nombre, $apellidop, $apellidom, $grupo, $curp, $materia, $usuario_tipo, $no_control);

    if ($stmt->execute()) {
        header('Location: alumnos.php?success=Alumno actualizado correctamente');
    } else {
        header('Location: alumnos.php?error=Error al actualizar alumno');
    }
    $stmt->close();
    $conn->close();
} else {
    header('Location: alumnos.php');
}
?>
