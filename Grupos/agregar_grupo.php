<?php
include '../conexion.php';

$nombre = $_POST['nombre'] ?? '';
$doc = $_POST['id_doc'] ?? '';

// Validar campos básicos (puedes agregar más validaciones aquí)
if (empty($nombre) || empty($doc)) {
    header("Location: grupos.php?error=insertfail");
    exit;
}

// Verificar si no_control ya existe
$sql_check = "SELECT ID_GRUPO FROM grupos WHERE ID_GRUPO = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("s", $no_control);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Ya existe, redirigir con error
    $stmt->close();
    $conn->close();
    header("Location: grupos.php?error=duplicate");
    exit;
}
$stmt->close();

// Insertar nuevo grupo
$sql_insert = "INSERT INTO grupos(NOMBRE, ID_DOC) VALUES (?, ?)";
$stmt = $conn->prepare($sql_insert);
$stmt->bind_param("ss", $nombre,$doc);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: grupos.php?success=1");
    exit;
} else {
    die("Error SQL: " . $stmt->error);
}
