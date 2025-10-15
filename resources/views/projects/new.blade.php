<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestión de Proyectos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f2f5;
    }
    .card {
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border: none;
    }
    .form-section {
      margin-bottom: 2rem;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card form-section p-4">
          <h4 class="text-primary text-center mb-3">
            <i class="bi bi-arrow-repeat me-2"></i>Actualizar Proyecto
          </h4>
          <form id="formEditProject" method="GET">
            <div class="mb-3">
              <label for="id" class="form-label">ID del Proyecto</label>
              <input type="number" class="form-control" id="id" name="id" placeholder="Ejemplo: 1" required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Buscar para Actualizar</button>
            </div>
          </form>
        </div>
        <div class="card form-section p-4">
          <h4 class="text-danger text-center mb-3">
            <i class="bi bi-trash3 me-2"></i>Eliminar Proyecto
          </h4>
          <form action="" method="POST" id="formDeleteProject">
            @csrf
            @method('DELETE')
            <div class="mb-3">
              <label for="id_delete" class="form-label">ID del Proyecto</label>
              <input type="number" class="form-control" id="id_delete" name="id" placeholder="Ejemplo: 1" required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-danger">Eliminar</button>
            </div>
          </form>
        </div>
        <div class="card form-section p-4">
          <h4 class="text-success text-center mb-3">
            <i class="bi bi-plus-circle me-2"></i>Ingresar Nuevo Proyecto
          </h4>
          <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            @method('POST')
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre del Proyecto</label>
              <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ejemplo: Aplicación H" required>
            </div>
            <div class="mb-3">
              <label for="descripcion" class="form-label">Descripción del Proyecto</label>
              <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Ejemplo: Aplicación móvil para gestionar tareas" required></textarea>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-success">Guardar</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
  <script>
    document.getElementById('formEditProject').addEventListener('submit', function (e) {
      e.preventDefault();
      const id = document.getElementById('id').value;
      if (id) {
        window.location.href = `/projects/${id}/edit`;
      } else {
        alert('Por favor, ingrese un ID válido.');
      }
    });

    document.getElementById('formDeleteProject').addEventListener('submit', function (e) {
      e.preventDefault();
      const id = document.getElementById('id_delete').value;
      if (id) {
        const form = e.target;
        form.action = `/projects/${id}`;
        form.submit();
      } else {
        alert('Por favor, ingrese un ID válido.');
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
