<?php
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION['ID_U'])) {
    header("Location: ../index.html");
    exit();
}

$nombre = $_SESSION['NOMBRE'];
$tipo = $_SESSION['ID_TU'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
    <link rel="stylesheet" href="../css/menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="menu-container">
        <h2>Bienvenido, <?php echo $nombre; ?> 👋</h2>
        <h3>Menú Principal</h3>
        <ul class="menu-list">
            <?php if ($tipo == 1): // Administrador ?>
                <li><a href="../Docentes/docentes.php"><span class="icon"><i class="fas fa-chalkboard-teacher"></i></span>Docente</a></li>
                <li><a href="../Materias/materias.html"><span class="icon"><i class="fas fa-book"></i></span>Materias</a></li>
                <li><a href="../Calificaciones/calificaciones.html"><span class="icon"><i class="fas fa-clipboard-check"></i></span>Calificaciones</a></li>
                <li><a href="../Alumnos/alumnos.html"><span class="icon"><i class="fas fa-user-graduate"></i></span>Alumnos</a></li>
                <li><a href="../Grupos/grupos.html"><span class="icon"><i class="fas fa-users"></i></span>Grupos</a></li>
                <li><a href="../Administrar Usuarios/admin_user.php"><span class="icon"><i class="fas fa-user-cog"></i></span>Administrar Usuarios</a></li>
            <?php else: // Usuario común ?>
                <li><a href="../Materias/materias.html"><span class="icon"><i class="fas fa-book"></i></span>Materias</a></li>
                <li><a href="../Calificaciones/calificaciones.html"><span class="icon"><i class="fas fa-clipboard-check"></i></span>Calificaciones</a></li>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>
