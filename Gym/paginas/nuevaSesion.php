<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/styleform.css">
</head>

<body>
    <button class="btn-volver" onclick="window.location.href='../index.php'">←</button>

    <div class="registro-container">
        <form id="FormularioRegistro" class="registro-form">
            <h1>Crea una cuenta</h1>
            <p>Únete a nuestra comunidad de fitness y empieza tu camino hacia una vida más saludable.</p>

            <div class="form-group">
                <label for="Nombre">Nombre completo</label>
                <input type="text" id="Nombre" name="Nombre" required placeholder="Tu nombre completo">
            </div>

            <div class="form-group">
                <label for="Email">Correo electrónico</label>
                <input type="email" id="Email" name="Email" required placeholder="Correo electrónico">
            </div>

            <div class="form-group">
                <label for="Contrasena">Contraseña</label>
                <input type="password" id="Contrasena" name="Contrasena" required placeholder="Crea una contraseña">
            </div>

            <div class="form-group">
                <label for="ConfirmarContrasena">Confirmar contraseña</label>
                <input type="password" id="ConfirmarContrasena" name="ConfirmarContrasena" required placeholder="Confirma tu contraseña">
            </div>

            <div class="form-group">
                <label for="Plan">Elige un plan</label>
                <select id="Plan" name="Plan" required>
                    <option value="Plan Básico">Básico</option>
                    <option value="Plan Semanal">Semanal</option>
                    <option value="Plan Mensual">Mensual</option>
                </select>
            </div>

            <button type="submit" class="btn">Registrar</button>

            <div class="text-center">
                <p>¿Ya tienes una cuenta? <a href="./inicioSesion.php">Inicia sesión</a></p>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/registro.js"></script>
</body>

</html>