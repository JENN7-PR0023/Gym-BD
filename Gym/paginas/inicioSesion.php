<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/styleform.css">
</head>

<body>
<button class="btn-volver" onclick="window.location.href='../index.php'">←</button>
    <div class="section-container">
        <div class="login-container">
            <div class="login-form">
                <h2 class="section-header">Inicia Sesión</h2>
                <form id="FormularioSesion">
                    <div class="input-group">
                        <label for="Email">Correo Electrónico</label>
                        <input type="email" id="Email" name="Email" placeholder="Tu correo electrónico" required>
                    </div>
                    <div class="input-group">
                        <label for="Contraseña">Contraseña</label>
                        <input type="password" id="Contraseña" name="Contraseña" placeholder="Tu contraseña" required>
                    </div>
                    <button type="submit" class="btn">Iniciar Sesión</button>
                </form>
                <p class="signup-link">¿No tienes cuenta? <a href="./nuevaSesion.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/sesion.js"></script>
</body>

</html>