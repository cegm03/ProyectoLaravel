<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Actualizar Proyecto</title>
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
          <h4 class="text-primary text-center mb-3">
            <i class="bi bi-pencil-square me-2"></i>Actualizar Proyecto
          </h4>
          <form action="{{ route('projects.update', $proyecto->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre del Proyecto</label>
              <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $proyecto->nombre }}" required>
            </div>
            <div class="mb-3">
              <label for="descripcion" class="form-label">Descripción</label>
              <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required>{{ $proyecto->descripcion }}</textarea>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-arrow-repeat me-1"></i>Actualizar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
