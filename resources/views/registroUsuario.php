<?php
require_once __DIR__ . "/../../app/controladores/UsuarioController.php";

$controller = new UsuarioController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->registrar($_POST['nombre'], $_POST['correo'], $_POST['password'], $_POST['rol_id']);
    header("Location: lista.php"); 
    exit;
}
?>
<h2>Registrar Usuario</h2>
<form method="POST">
    <label>Nombre: <input type="text" name="nombre" required></label><br>
    <label>Correo: <input type="email" name="correo" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <label>Rol:
        <select name="rol_id">
            <option value="1">Administrador</option>
            <option value="2">Coordinador</option>
            <option value="3">Aprendiz</option>
        </select>
    </label><br>
    <button type="submit">Registrar</button>
</form>
