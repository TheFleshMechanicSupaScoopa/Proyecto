<?php
session_start();
require_once "conexion.php";

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// --- 1️⃣ Administradores ---
$sql = "SELECT ID_U AS ID, NOMBRE, APELLIDOS, CONTRASENA 
        FROM usuarios 
        WHERE USUARIO = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    if ($password === $fila['CONTRASENA']) { // contraseña real del admin
        $_SESSION['ID_U'] = $fila['ID'];
        $_SESSION['NOMBRE'] = $fila['NOMBRE'];
        $_SESSION['APELLIDOS'] = $fila['APELLIDOS'];
        $_SESSION['USUARIO'] = $usuario;
        $_SESSION['ID_TU'] = 1;
        header("Location: Menu/menu.php");
        exit();
    }
}

// --- 2️⃣ Docentes ---
$sql = "SELECT ID_DOC AS ID, NOMBRE, APELLIDO_P, APELLIDO_M, RFC 
        FROM docentes 
        WHERE NOMBRE = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    if ($password === $fila['RFC']) { // contraseña = RFC
        $_SESSION['ID_U'] = $fila['ID'];
        $_SESSION['NOMBRE'] = $fila['NOMBRE'] . ' ' . $fila['APELLIDO_P'];
        $_SESSION['APELLIDOS'] = $fila['APELLIDO_M'];
        $_SESSION['USUARIO'] = $usuario;
        $_SESSION['ID_TU'] = 2;
        header("Location: Menu/menu.php");
        exit();
    }
}

// --- 3️⃣ Alumnos ---
$sql = "SELECT ID_A AS ID, NOMBRE, APELLIDO_P, APELLIDO_M, CURP 
        FROM alumnos 
        WHERE NOMBRE = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    if ($password === $fila['CURP']) { // contraseña = CURP
        $_SESSION['ID_U'] = $fila['ID'];
        $_SESSION['NOMBRE'] = $fila['NOMBRE'] . ' ' . $fila['APELLIDO_P'];
        $_SESSION['APELLIDOS'] = $fila['APELLIDO_M'];
        $_SESSION['USUARIO'] = $usuario;
        $_SESSION['ID_TU'] = 3;
        header("Location: Menu/menu.php");
        exit();
    }
}

// Si no se encontró
echo "⚠️ Usuario o contraseña incorrectos.";

$stmt->close();
$conn->close();
?>
