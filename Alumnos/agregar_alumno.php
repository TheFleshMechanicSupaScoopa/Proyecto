<?php
include '../conexion.php';

$nombre = $_POST['nombre'] ?? '';
$apellidop = $_POST['ap_p'] ?? '';
$apellidom = $_POST['ap_m'] ?? '';
$grupo = $_POST['id_grupo'] ?? '';
$curp = $_POST['curp'] ?? '';
$materia = $_POST['id_materia'] ?? '';
$usuario_tipo = $_POST['id_tu'] ?? '';

// Validar campos básicos (puedes agregar más validaciones aquí)
if (empty($nombre) || empty($apellidop) || empty($apellidom) || empty($grupo) || empty($curp) || empty ($materia) || empty($usuario_tipo)) {
    header("Location: alumnos.php?error=insertfail");
    exit;
}

// Verificar si no_control ya existe
$sql_check = "SELECT NO_CONTROL FROM alumnos WHERE NO_CONTROL = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("s", $no_control);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Ya existe, redirigir con error
    $stmt->close();
    $conn->close();
    header("Location: alumnos.php?error=duplicate");
    exit;
}
$stmt->close();

// Insertar nuevo alumno
$sql_insert = "INSERT INTO alumnos(NOMBRE, APELLIDO_P, Apellido_M, ID_GRUPO, CURP, ID_MATERIA ,ID_TU) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql_insert);
$stmt->bind_param("sssssss", $nombre, $apellidop, $apellidom, $grupo, $curp, $materia, $usuario_tipo);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: alumnos.php?success=1");
    exit;
} else {
    die("Error SQL: " . $stmt->error);
}
