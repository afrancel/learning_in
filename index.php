<?php
session_start();
require_once 'config.php';

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// Manejar logout
if (isset($_GET['logout'])) {
    session_destroy();
    session_start(); // Reiniciar sesion limpia
    $message = "Has cerrado sesion exitosamente.";
}

// Solo redirigir si esta autenticado Y no viene de logout
if (isLoggedIn() && !isset($_GET['logout'])) {
    header('Location: add.php');
    exit;
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error = "Por favor completa todos los campos.";
    } elseif ($username === USERNAME && $password === PASSWORD) {
        // Login exitoso - USAR EL SISTEMA CORRECTO
        $_SESSION['logged_in'] = true;  // ← ARREGLADO
        $_SESSION['username'] = $username;
        header('Location: add.php');
        exit;
    } else {
        $error = "Usuario o contrasena incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Vocabulario en Ingles</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Sistema de Vocabulario</h1>
            <p>Aprende ingles de forma efectiva</p>
        </div>

        <!-- Mensajes -->
        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (isset($message)): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Formulario de login -->
        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       required 
                       autocomplete="username"
                       placeholder="Ingresa tu usuario">
            </div>

            <div class="form-group">
                <label for="password">Contrasena:</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       placeholder="Ingresa tu contrasena">
            </div>

            <button type="submit">Iniciar Sesion</button>
        </form>

        <!-- Caracteristicas del sistema -->
        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
            <h3 style="color: #007cba; margin-bottom: 15px; text-align: center;">Caracteristicas del Sistema</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #28a745; font-weight: bold; margin-right: 8px;">✓</span>
                    Agregar y gestionar tu vocabulario personal
                </li>
                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #28a745; font-weight: bold; margin-right: 8px;">✓</span>
                    Sistema de estudio interactivo
                </li>
                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #28a745; font-weight: bold; margin-right: 8px;">✓</span>
                    Busqueda avanzada con edicion
                </li>
                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #28a745; font-weight: bold; margin-right: 8px;">✓</span>
                    Lista de los 100 verbos mas usados
                </li>
                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                    <span style="color: #28a745; font-weight: bold; margin-right: 8px;">✓</span>
                    Estadisticas de progreso
                </li>
                <li style="padding: 8px 0;">
                    <span style="color: #28a745; font-weight: bold; margin-right: 8px;">✓</span>
                    Interfaz responsive (movil y desktop)
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Auto-focus en el campo de usuario al cargar
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('username').focus();
        });

        // Manejar Enter en los campos
        document.getElementById('username').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('password').focus();
            }
        });

        document.getElementById('password').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('form').submit();
            }
        });
    </script>
</body>
</html>