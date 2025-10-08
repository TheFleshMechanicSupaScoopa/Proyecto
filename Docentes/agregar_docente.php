<?php
include '../conexion.php';

$nombre = $_POST['nombre'] ?? '';
$apellidop = $_POST['ap_p'] ?? '';
$apellidom = $_POST['ap_m'] ?? '';
$especialidad= $_POST['especialidad'] ?? '';
$rfc = $_POST['rfc'] ?? '';
$usuario_tipo = $_POST['id_tu'] ?? '';

// Validar campos básicos (puedes agregar más validaciones aquí)
if (empty($nombre) || empty($apellidop) || empty($apellidom) || empty($especialidad) || empty($rfc) || empty($usuario_tipo)) {
    header("Location: docentes.php?error=insertfail");
    exit;
}

// Verificar si no_control ya existe
$sql_check = "SELECT ID_DOC FROM docentes WHERE ID_DOC = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("s", $no_control);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Ya existe, redirigir con error
    $stmt->close();
    $conn->close();
    header("Location: docentes.php?error=duplicate");
    exit;
}
$stmt->close();

// Insertar nuevo docente
$sql_insert = "INSERT INTO docentes (NOMBRE, APELLIDO_P, Apellido_M, ESPECIALIDAD, RFC, ID_TU) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql_insert);
$stmt->bind_param("ssssss", $nombre, $apellidop, $apellidom, $especialidad, $rfc, $usuario_tipo);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: docentes.php?success=1");
    exit;
} else {
    die("Error SQL: " . $stmt->error);
}
