<?php
include '../conexion.php';

$error = null;
$success = null;

// Capturamos el parámetro error o success desde la URL (GET)
if (isset($_GET['error'])) {
    $error = $_GET['error'];
} elseif (isset($_GET['success'])) {
    $success = $_GET['success'];
}

$sql = "SELECT ID_MATERIA, NOMBRE, ID_DOC FROM materias";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>
    <link rel="stylesheet" href="../css/alumnos.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
<div class="container-fluid sidebar-animate">
  <div class="row">
    <nav class="col-md-3 col-lg-2 sidebar sidebar-animate">
      <h4 class="sidebar-title">Menú</h4>
      <ul class="nav flex-column">
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Menu/menu.php">Inicio</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Docentes/docentes.php">Docente</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Materias/materias.php">Materias</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Calificaciones/calificaciones.html">Calificaciones</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Alumnos/alumnos.php">Alumnos</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Grupos/grupos.php">Grupos</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../index.html">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</div>

<!-- Contenido principal -->
<div class="calificaciones-container container mt-4">

  <h2>Alumnos</h2>

  <div class="search-bar mb-3 text-end">
    <input
      type="text"
      id="searchInput"
      class="form-control"
      placeholder="Buscar materia..."
      style="max-width:300px; display:inline-block;"
    />
  </div>

  <div class="table-responsive">
    <table class="table table-striped calificaciones-table" id="calificacionesTable">
      <thead>
        <tr>
          <th>Materia</th>
          <th>Nombre</th>
          <th>Docente</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($resultado->num_rows > 0): ?>
          <?php while($row = $resultado->fetch_assoc()): ?>
            <tr 
              data-id_materia="<?= htmlspecialchars($row['ID_MATERIA']) ?>"
              data-nombre="<?= htmlspecialchars($row['NOMBRE']) ?>"
              data-id_doc="<?= htmlspecialchars($row['ID_DOC']) ?>"
              style="cursor:pointer;"
              title="Haz clic para seleccionar esta materia"
            >
              <td><?= htmlspecialchars($row['ID_MATERIA']) ?></td>
              <td><?= htmlspecialchars($row['NOMBRE']) ?></td>
              <td><?= htmlspecialchars($row['ID_DOC']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4">No hay materias registradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Botones juntos -->
  <div class="button-group text-center mt-3">
    <button onclick="window.location.href='../Menu/menu.php'" class="btn btn-secondary mx-2">Volver al Inicio</button>

    <button type="button" class="btn btn-success mx-2" data-bs-toggle="modal" data-bs-target="#agregarMateriaModal">
      Agregar Grupo
    </button>

    <button id="btnEditar" type="button" class="btn btn-primary mx-2" disabled data-bs-toggle="modal" data-bs-target="#editarMateriaModal">
      Editar Grupo
    </button>

    <form id="formEliminar" action="eliminar_materia.php" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Seguro que deseas eliminar esta materia?');">
      <input type="hidden" name="id_materia" id="eliminar_id_materia" value="" />
      <button id="btnEliminar" type="submit" class="btn btn-danger mx-2" disabled>Eliminar Materia</button>
    </form>
  </div>

</div>

<!-- Modal para agregar docente -->
<div class="modal fade" id="agregarMateriaModal" tabindex="-1" aria-labelledby="agregarMateriaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="agregar_materia.php" method="POST" class="modal-content p-4 rounded-4 shadow-lg">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="agregarMateriaLabel">Agregar Nueva Materia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

        <div class="modal-body">
            <div class="form-floating mb-3">
          <input type="text" class="form-control" id="id_materia" name="id_materia" hidden />
            </div>
            <div class="form-floating mb-3">
          <input type="text" class="form-control" id="nombre" name="nombre" required />
          <label for="nombre">Nombre</label>
            </div>
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="id_doc" name="id_doc" required />
          <label for="id_doc">Docente</label>
            </div>
        </div>
      <div class="modal-footer border-0 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-success">Guardar Materia</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal para editar docente -->
<div class="modal fade" id="editarMateriaModal" tabindex="-1" aria-labelledby="editarMateriaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="editar_materia.php" method="POST" class="modal-content p-4 rounded-4 shadow-lg">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="editarMateriaLabel">Editar Materia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <div class="modal-body">
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_id_materia" name="id_materia" hidden />
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_nombre" name="nombre" required />
          <label for="nombre">Nombre</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_id_doc" name="id_doc" required/>
          <label for="id_doc">Docente</label>
        </div>
        
      <div class="modal-footer border-0 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal emergente de mensajes -->
<div id="messageModal" class="message-modal" style="display:none;">
  <div class="message-content">
    <span id="closeMessageBtn" class="close-btn" aria-label="Cerrar mensaje">&times;</span>
    <div id="messageText"></div>
  </div>
</div>

<!-- Botón para cambiar tema -->
<button id="toggleThemeBtn" aria-label="Cambiar tema" title="Cambiar tema" style="position: fixed; bottom: 20px; right: 20px; background:none; border:none; cursor:pointer;">
  <svg id="themeIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="30" height="30"></svg>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Búsqueda en tabla
  document.getElementById('searchInput').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#calificacionesTable tbody tr');
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
  });

  // Variables para seleccionar fila y activar botones
  const table = document.getElementById('calificacionesTable');
  const btnEditar = document.getElementById('btnEditar');
  const btnEliminar = document.getElementById('btnEliminar');
  const eliminarInput = document.getElementById('eliminar_id_materia');

  let filaSeleccionada = null;

  table.querySelectorAll('tbody tr').forEach(row => {
    row.addEventListener('click', () => {
      // Quitar selección previa
      if (filaSeleccionada) filaSeleccionada.classList.remove('table-primary');

      // Seleccionar esta fila
      filaSeleccionada = row;
      filaSeleccionada.classList.add('table-primary');

      // Habilitar botones y setear datos para editar y eliminar
      btnEditar.disabled = false;
      btnEliminar.disabled = false;

      // Setear datos en el modal editar
      document.getElementById('edit_id_materia').value = filaSeleccionada.dataset.id_materia;
      document.getElementById('edit_nombre').value = filaSeleccionada.dataset.nombre;
      document.getElementById('edit_id_doc').value = filaSeleccionada.dataset.id_doc;
      // Setear valor para eliminar
      eliminarInput.value = filaSeleccionada.dataset.id_materia;
    });
  });
  // Iconos para cambio de tema
  const toggleThemeBtn = document.getElementById('toggleThemeBtn');
  const themeIcon = document.getElementById('themeIcon');
  const body = document.body;

  const sunSVG = `
    <circle cx="12" cy="12" r="5" fill="orange" />
    <g stroke="orange" stroke-width="2">
      <line x1="12" y1="1" x2="12" y2="4" />
      <line x1="12" y1="20" x2="12" y2="23" />
      <line x1="4.22" y1="4.22" x2="6.34" y2="6.34" />
      <line x1="17.66" y1="17.66" x2="19.78" y2="19.78" />
      <line x1="1" y1="12" x2="4" y2="12" />
      <line x1="20" y1="12" x2="23" y2="12" />
      <line x1="4.22" y1="19.78" x2="6.34" y2="17.66" />
      <line x1="17.66" y1="6.34" x2="19.78" y2="4.22" />
    </g>
  `;

  const moonSVG = `
    <path fill="#00ff9d" d="M14.53 2.53a8 8 0 1 0 0 16a7 7 0 1 1 0-16z" />
  `;

  function setIcon(dark) {
    themeIcon.innerHTML = dark ? moonSVG : sunSVG;
  }

  // Carga inicial del tema guardado
  let darkTheme = localStorage.getItem('darkTheme') === 'true';
  if (darkTheme) {
    body.classList.add('dark-theme');
  }
  setIcon(darkTheme);

  toggleThemeBtn.addEventListener('click', () => {
    darkTheme = !darkTheme;
    if (darkTheme) {
      body.classList.add('dark-theme');
    } else {
      body.classList.remove('dark-theme');
    }
    localStorage.setItem('darkTheme', darkTheme);
    setIcon(darkTheme);
  });

  // Mensajes emergentes para errores o éxito (si hay)
  const error = <?= json_encode($error) ?>;
  const success = <?= json_encode($success) ?>;

  if (error || success) {
    alert(error ? 'Error: ' + error : 'Éxito: ' + success);
  }
</script>

</body>
</html>