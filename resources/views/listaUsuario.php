<?php
require_once __DIR__ . "/../../app/controladores/UsuarioController.php";
$controller = new UsuarioController();
$usuarios = $controller->listar();
?>
<h2>Lista de Usuarios</h2>
<a href="registro.php">Registrar nuevo</a>
<table border="1">
    <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr>
    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= $u['id_usuario'] ?></td>
            <td><?= $u['nombre'] ?></td>
            <td><?= $u['correo'] ?></td>
            <td><?= $u['rol'] ?></td>
            <td>
                <a href="editar.php?id=<?= $u['id_usuario'] ?>">Editar</a>
                <a href="eliminar.php?id=<?= $u['id_usuario'] ?>">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
