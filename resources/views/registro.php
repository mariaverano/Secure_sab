<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Coordinador</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

  <h2 class="mb-4">Registrar Coordinador</h2>

<form action="../../app/controladores/CoordinadorController.php" method="POST">

    <div class="mb-3">
      <label class="form-label">Cédula:</label>
      <input type="text" class="form-control" name="id_usuario" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Correo:</label>
      <input type="email" class="form-control" name="correo" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nombre:</label>
      <input type="text" class="form-control" name="nombre" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Apellido:</label>
      <input type="text" class="form-control" name="apellido" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Teléfono:</label>
      <input type="text" class="form-control" name="telefono">
    </div>
    <div class="mb-3">
      <label class="form-label">Estado:</label>
      <select name="estado" class="form-select">
        <option value="activo">Activo</option>
        <option value="inactivo">Inactivo</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success" name="accion" value="registrar">Registrar</button>
  </form>

  <div class="mt-3">
    <a href="lista.php" class="btn btn-secondary">Ver lista de coordinadores</a>
  </div>

</body>
</html>
