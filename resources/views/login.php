<?php
session_start();
require_once "../php/conexion.php";
require_once "../php/UsuarioDAO.php";
require_once "../php/UsuarioDTO.php";

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Iniciar Sesión - Aprendiz SENA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlalXk/w/C4l5/b2z5x5t5+P5o3+p2/A6t2Z5Q3O1m6Q2b3j4O2r3a4C5D6S7/8N2f4R5Z6P7E8T9I0=" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/login.css" />
</head>
<body>
    <div class="login-container container d-flex flex-column justify-content-center align-items-center vh-100">
        <div class="login-header text-center mb-4">
            <p class="h4">SecureSab</p>
            <h2>Iniciar Sesión</h2>
        </div>
        <form id="loginForm" class="w-100" style="max-width: 400px;">
            <div class="input-group-custom mb-3">
                <label for="username" class="form-label">Usuario:</label>
                <input type="text" id="username" name="username" required aria-label="Nombre de usuario" placeholder="tu_usuario" class="form-control" />
            </div>
            <div class="input-group-custom mb-3">
                <label for="password" class="form-label">Contraseña:</label>
                <input type="password" id="password" name="password" required aria-label="Contraseña" placeholder="tu_contraseña" class="form-control" />
            </div>
            <button type="submit" class="btn login-btn">Acceder</button>
            <p id="errorMessage" class="error-message text-danger mt-2"></p>
        </form>

        <p class="register-link mt-3">
            ¿No tienes una cuenta? 
            <a href="#" onclick="window.location.href='404.html'; return false;">Regístrate aquí</a>
        </p>
    </div>

    <script src="login.js"></script>
    <!-- Bootstrap JS Bundle (Popper + Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>