<?php
// editar.php
require_once __DIR__ . '/app/modelos/CoordinadorDAO.php';

if (!isset($_GET['id'])) {
    die("ID de coordinador no proporcionado.");
}

$dao = new CoordinadorDAO();
$coordinador = $dao->obtenerCoordinadorPorId($_GET['id']); // este método lo debes tener en el DAO

if (!$coordinador) {
    die("Coordinador no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Coordinador</title>
</head>
<body>
    <h2>Editar Coordinador</h2>
    <form action="controladores/coordinadorControlador.php" method="POST">
        <input type="hidden" name="id_usuario" value="<?= $coordinador['id_usuario'] ?>">

        <label>Cédula:</label>
        <input type="text" name="cedula" value="<?= $coordinador['cedula'] ?>" required><br>

        <label>Correo:</label>
        <input type="email" name="correo" value="<?= $coordinador['correo'] ?>" required><br>

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $coordinador['nombre'] ?>" required><br>

        <label>Apellido:</label>
        <input type="text" name="apellido" value="<?= $coordinador['apellido'] ?>" required><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?= $coordinador['telefono'] ?>" required><br>

        <label>Estado:</label>
        <select name="estado">
            <option value="Activo" <?= $coordinador['estado']=="Activo"?"selected":"" ?>>Activo</option>
            <option value="Inactivo" <?= $coordinador['estado']=="Inactivo"?"selected":"" ?>>Inactivo</option>
        </select><br><br>

        <button type="submit" name="btnEditar">Guardar cambios</button>
    </form>
    <br>
    <a href="listar.php">Volver a la lista</a>
</body>
</html>
