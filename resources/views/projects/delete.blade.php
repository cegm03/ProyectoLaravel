<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Eliminar Proyecto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f0f2f5; }
    .card { box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: none; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4">
          <h4 class="text-danger text-center mb-3">
            <i class="bi bi-trash3-fill me-2"></i>Eliminar Proyecto
          </h4>
          <form action="{{ route('projects.destroy', $proyecto->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="mb-3">
              <label for="id_delete" class="form-label">ID del Proyecto</label>
              <input type="number" class="form-control" id="id_delete" name="id" value="{{ $proyecto->id }}" readonly>
            </div>
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre del Proyecto</label>
              <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $proyecto->nombre }}" readonly>
            </div>
            <div class="mb-3">
              <label for="descripcion" class="form-label">Descripción</label>
              <textarea class="form-control" id="descripcion" name="descripcion" rows="3" readonly>{{ $proyecto->descripcion }}</textarea>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-danger">
                <i class="bi bi-x-circle me-1"></i>Eliminar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
