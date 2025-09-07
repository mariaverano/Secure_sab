<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Aprendiz SENA</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <p>SecureSab</p>
            <h2>Iniciar Sesión</h2>
        </div>

        <form id="loginForm" action="{{ route('login') }}" method="POST">
            @csrf <div class="input-group">
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required>
            </div>
            <div class="input-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            @if ($errors->any())
                <p class="error-message" style="opacity: 1; color: red;">
                    {{ $errors->first('username') }}
                </p>
            @endif
            
            <button type="submit" class="login-btn">Acceder</button>
        </form>

        <p class="forgot-password">¿No tienes una cuenta? <a href="#">Regístrate aquí</a></p>
    </div>
</body>
</html>