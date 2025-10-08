<?php
require_once "../conexion.php";

$mensaje = "";

// CRUD OPERATIONS
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $usuario = $_POST['usuario'];
        $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
        $id_tu = intval($_POST['id_tu']);

        $sql = "INSERT INTO usuarios (NOMBRE, APELLIDOS, USUARIO, CONTRASENA, ID_TU) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre, $apellidos, $usuario, $contrasena, $id_tu);

        $mensaje = $stmt->execute() ? "✅ Usuario creado correctamente." : "❌ Error: " . $stmt->error;
        $stmt->close();

    } elseif ($accion === 'actualizar') {
        $id_u = intval($_POST['id_u']);
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $usuario = $_POST['usuario'];
        $id_tu = intval($_POST['id_tu']);

        if (!empty($_POST['contrasena'])) {
            $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET NOMBRE=?, APELLIDOS=?, USUARIO=?, CONTRASENA=?, ID_TU=? WHERE ID_U=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssii", $nombre, $apellidos, $usuario, $contrasena, $id_tu, $id_u);
        } else {
            $sql = "UPDATE usuarios SET NOMBRE=?, APELLIDOS=?, USUARIO=?, ID_TU=? WHERE ID_U=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssii", $nombre, $apellidos, $usuario, $id_tu, $id_u);
        }

        $mensaje = $stmt->execute() ? "✅ Usuario actualizado correctamente." : "❌ Error: " . $stmt->error;
        $stmt->close();

    } elseif ($accion === 'eliminar') {
        $id_u = intval($_POST['id_u']);
        $sql = "DELETE FROM usuarios WHERE ID_U=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_u);
        $mensaje = $stmt->execute() ? "✅ Usuario eliminado correctamente." : "❌ Error: " . $stmt->error;
        $stmt->close();
    }
}

// Obtener usuarios
$usuarios = [];
$sql = "SELECT ID_U, NOMBRE, APELLIDOS, USUARIO, ID_TU FROM usuarios ORDER BY ID_U ASC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_user.css">
</head>
<body>
<div class="container mt-4">
    <h2>Administrar Usuarios</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div class="container-fluid sidebar-animate">
    <!-- Menú lateral -->
     <div class="row">
      <nav class="col-md-3 col-lg-2 sidebar sidebar-animate">
        <h4 class="sidebar-title">Menú</h4>
        <ul class="nav flex-column">
          <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Menu/menu.php">Inicio</a></li>
          <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Docentes/docentes.php">Docente</a></li>
          <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Materias/materias.html">Materias</a></li>
          <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Calificaciones/calificaciones.html">Calificaciones</a></li>
          <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Alumnos/alumnos.html">Alumnos</a></li>
          <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Grupos/grupos.html">Grupos</a></li>
          <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../index.html">Cerrar Sesión</a></li>
        </ul>
      </nav>

      </div>
      </div>

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalCrear">Agregar Usuario</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID_U</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Usuario</th>
                <th>ID_TU</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['ID_U'] ?></td>
                    <td><?= htmlspecialchars($u['NOMBRE']) ?></td>
                    <td><?= htmlspecialchars($u['APELLIDOS']) ?></td>
                    <td><?= htmlspecialchars($u['USUARIO']) ?></td>
                    <td><?= $u['ID_TU'] ?></td>
                    <td>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar"
                            onclick="cargarEditar(<?= $u['ID_U'] ?>, '<?= addslashes($u['NOMBRE']) ?>', '<?= addslashes($u['APELLIDOS']) ?>', '<?= addslashes($u['USUARIO']) ?>', <?= $u['ID_TU'] ?>)">
                            Editar
                        </button>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                            onclick="cargarEliminar(<?= $u['ID_U'] ?>, '<?= addslashes($u['USUARIO']) ?>')">
                            Eliminar
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- MODALES -->

<!-- Crear -->
<div class="modal fade" id="modalCrear" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST">
      <input type="hidden" name="accion" value="crear">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input required name="nombre" class="form-control mb-2" placeholder="Nombre">
        <input required name="apellidos" class="form-control mb-2" placeholder="Apellidos">
        <input required name="usuario" class="form-control mb-2" placeholder="Usuario">
        <input required name="contrasena" type="password" class="form-control mb-2" placeholder="Contraseña">
        <input required name="id_tu" type="number" class="form-control mb-2" placeholder="ID_TU">
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-success" type="submit">Crear</button>
      </div>
    </form>
  </div>
</div>

<!-- Editar -->
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST">
      <input type="hidden" name="accion" value="actualizar">
      <input type="hidden" name="id_u" id="editIdU">
      <div class="modal-header">
        <h5 class="modal-title">Editar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input required name="nombre" id="editNombre" class="form-control mb-2">
        <input required name="apellidos" id="editApellidos" class="form-control mb-2">
        <input required name="usuario" id="editUsuario" class="form-control mb-2">
        <input name="contrasena" type="password" class="form-control mb-2" placeholder="Contraseña nueva (opcional)">
        <input required name="id_tu" id="editIdTu" type="number" class="form-control mb-2">
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-primary" type="submit">Actualizar</button>
      </div>
    </form>
  </div>
</div>

<!-- Eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST">
      <input type="hidden" name="accion" value="eliminar">
      <input type="hidden" name="id_u" id="deleteIdU">
      <div class="modal-header">
        <h5 class="modal-title">Eliminar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        ¿Estás seguro de eliminar al usuario <strong id="deleteUsuarioNombre"></strong>?
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-danger" type="submit">Eliminar</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function cargarEditar(id, nombre, apellidos, usuario, id_tu) {
    document.getElementById('editIdU').value = id;
    document.getElementById('editNombre').value = nombre;
    document.getElementById('editApellidos').value = apellidos;
    document.getElementById('editUsuario').value = usuario;
    document.getElementById('editIdTu').value = id_tu;
}
function cargarEliminar(id, usuario) {
    document.getElementById('deleteIdU').value = id;
    document.getElementById('deleteUsuarioNombre').textContent = usuario;
}
</script>
</body>
</html>
