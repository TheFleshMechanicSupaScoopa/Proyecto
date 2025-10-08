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

$sql = "SELECT ID_DOC, NOMBRE, APELLIDO_P, Apellido_M, ESPECIALIDAD, RFC, ID_TU FROM docentes";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Docentes</title>
  <link rel="stylesheet" href="../css/docente.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    /* Resalta la fila seleccionada */
    .table-primary {
      background-color: #cce5ff !important;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="container-fluid sidebar-animate">
  <div class="row">
    <nav class="col-md-3 col-lg-2 sidebar sidebar-animate">
      <h4 class="sidebar-title">Menú</h4>
      <ul class="nav flex-column">
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Menu/menu.php">Inicio</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="docentes.php">Docente</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Materias/materias.html">Materias</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Calificaciones/calificaciones.html">Calificaciones</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Alumnos/alumnos.html">Alumnos</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../Grupos/grupos.html">Grupos</a></li>
        <li class="nav-item sidebar-item"><a class="nav-link text-white" href="../index.html">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</div>

<!-- Contenido principal -->
<div class="calificaciones-container container mt-4">

  <h2>Docentes</h2>

  <div class="search-bar mb-3 text-end">
    <input
      type="text"
      id="searchInput"
      class="form-control"
      placeholder="Buscar docente..."
      style="max-width:300px; display:inline-block;"
    />
  </div>

  <div class="table-responsive">
    <table class="table table-striped calificaciones-table" id="calificacionesTable">
      <thead>
        <tr>
          <th>ID_DOC</th>
          <th>Nombre</th>
          <th>Apellido Paterno</th>
          <th>Apellido Materno</th>
          <th>Especialidad</th>
          <th>RFC</th>
          <th>ID_TU</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($resultado->num_rows > 0): ?>
          <?php while($row = $resultado->fetch_assoc()): ?>
            <tr 
              data-no_control="<?= htmlspecialchars($row['ID_DOC']) ?>"
              data-nombre="<?= htmlspecialchars($row['NOMBRE']) ?>"
              data-apellido_p="<?= htmlspecialchars($row['APELLIDO_P']) ?>"
              data-apellido_m="<?= htmlspecialchars($row['Apellido_M']) ?>"
              data-especialidad="<?= htmlspecialchars($row['ESPECIALIDAD']) ?>"
              data-rfc="<?= htmlspecialchars($row['RFC']) ?>"
              data-id_tu="<?= htmlspecialchars($row['ID_TU']) ?>"
              style="cursor:pointer;"
              title="Haz clic para seleccionar este docente"
            >
              <td><?= htmlspecialchars($row['ID_DOC']) ?></td>
              <td><?= htmlspecialchars($row['NOMBRE']) ?></td>
              <td><?= htmlspecialchars($row['APELLIDO_P']) ?></td>
              <td><?= htmlspecialchars($row['Apellido_M']) ?></td>
              <td><?= htmlspecialchars($row['ESPECIALIDAD']) ?></td>
              <td><?= htmlspecialchars($row['RFC']) ?></td>
              <td><?= htmlspecialchars($row['ID_TU']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4">No hay docentes registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Botones juntos -->
  <div class="button-group text-center mt-3">
    <button onclick="window.location.href='../Menu/menu.php'" class="btn btn-secondary mx-2">Volver al Inicio</button>

    <button type="button" class="btn btn-success mx-2" data-bs-toggle="modal" data-bs-target="#agregarDocenteModal">
      Agregar Docente
    </button>

    <button id="btnEditar" type="button" class="btn btn-primary mx-2" disabled data-bs-toggle="modal" data-bs-target="#editarDocenteModal">
      Editar Docente
    </button>

    <form id="formEliminar" action="eliminar_docente.php" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Seguro que deseas eliminar este docente?');">
      <input type="hidden" name="id_doc" id="eliminar_id_doc" value="" />
      <button id="btnEliminar" type="submit" class="btn btn-danger mx-2" disabled>Eliminar Docente</button>
    </form>
  </div>

</div>

<!-- Modal para agregar docente -->
<div class="modal fade" id="agregarDocenteModal" tabindex="-1" aria-labelledby="agregarDocenteLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="agregar_docente.php" method="POST" class="modal-content p-4 rounded-4 shadow-lg">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="agregarDocenteLabel">Agregar Nuevo Docente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <div class="modal-body">
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="id_doc" name="id_doc" hidden />
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="nombre" name="nombre" required />
          <label for="nombre">Nombre</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="ap_p" name="ap_p" required />
          <label for="ap_p">Apellido Paterno</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="ap_m" name="ap_m" required />
          <label for="ap_m">Apellido Materno</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="especialidad" name="especialidad" required />
          <label for="especialidad">Especialidad</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="rfc" name="rfc" required />
          <label for="rfc">RFC</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="id_tu" name="id_tu" required />
          <label for="id_tu">Usuario tipo</label>
        </div>
      </div>

      <div class="modal-footer border-0 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-success">Guardar Docente</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal para editar docente -->
<div class="modal fade" id="editarDocenteModal" tabindex="-1" aria-labelledby="editarDocenteLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="editar_docente.php" method="POST" class="modal-content p-4 rounded-4 shadow-lg">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="editarDocenteLabel">Editar Docente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <div class="modal-body">
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_id_doc" name="id_doc" hidden />
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_nombre" name="nombre" required />
          <label for="nombre">Nombre</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_ap_p" name="ap_p" required/>
          <label for="ap_p">Apellido Paterno</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_ap_m" name="ap_m" required />
          <label for="ap_m">Apellido Materno</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_especialidad" name="especialidad" required />
          <label for="especialidad">Especialidad</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_rfc" name="rfc" required />
          <label for="rfc">RFC</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="edit_id_tu" name="id_tu" readonly/>
          <label for="id_tu">Usuario tipo</label>
        </div>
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
  const eliminarInput = document.getElementById('eliminar_id_doc');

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
      document.getElementById('edit_id_doc').value = filaSeleccionada.dataset.no_control;
      document.getElementById('edit_nombre').value = filaSeleccionada.dataset.nombre;
      document.getElementById('edit_ap_p').value = filaSeleccionada.dataset.apellido_p;
      document.getElementById('edit_ap_m').value = filaSeleccionada.dataset.apellido_m;
      document.getElementById('edit_especialidad').value = filaSeleccionada.dataset.especialidad;
      document.getElementById('edit_rfc').value = filaSeleccionada.dataset.rfc;
      document.getElementById('edit_id_tu').value = filaSeleccionada.dataset.id_tu;

      // Setear valor para eliminar
      eliminarInput.value = filaSeleccionada.dataset.no_control;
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
