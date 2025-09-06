<?php
require_once __DIR__ . '/../../app/modelos/CoordinadorDAO.php';
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Coordinadores</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

  <h2 class="mb-4">Lista de Coordinadores</h2>

  <a href="registro.php" class="btn btn-success mb-3">➕ Registrar Coordinador</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Cédula</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($coordinadores)): ?>
        <?php foreach ($coordinadores as $c): ?>
          <tr>
            <td><?= $c['id_usuario'] ?></td>
            <td><?= $c['nombre'] ?></td>
            <td><?= $c['apellido'] ?></td>
            <td><?= $c['correo'] ?></td>
            <td><?= $c['telefono'] ?></td>
            <td>
              <span class="badge <?= $c['estado'] == 'activo' ? 'bg-success' : 'bg-danger' ?>">
                <?= ucfirst($c['estado']) ?>
              </span>
            </td>
            <td>
              <a href="editar.php?id=<?= $c['id_usuario'] ?>" class="btn btn-warning btn-sm">✏ Editar</a>
              <a href="../../app/controladores/CoordinadorController.php?accion=eliminar&id=<?= $c['id_usuario'] ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('¿Seguro que deseas eliminar este coordinador?');">
                 🗑 Eliminar
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center">No hay coordinadores registrados.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

</body>
</html>
