<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ./inicioSesion.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesiones del Usuario</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styletabla.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <button class="btn-volver" onclick="window.location.href='../index.php'">←</button>

    <div class="container mt-5">
        <h2>Mis Sesiones</h2>
        <button class="btn btn-success mb-3" onclick="abrirModalAgregar()">Agregar Sesión</button>

        <div id="sesionesTable"></div>
    </div>

    <div class="modal" id="modalAgregar" tabindex="-1" role="dialog" aria-labelledby="modalAgregarLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAgregarLabel">Agregar Nueva Sesión</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formAgregarSesion">
                        <div class="form-group">
                            <label for="fechaSesionAgregar">Fecha</label>
                            <input type="date" id="fechaSesionAgregar" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="horaSesionAgregar">Hora</label>
                            <input type="time" id="horaSesionAgregar" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="instructorSesionAgregar">Instructor</label>
                            <select id="instructorSesionAgregar" class="form-control">
                                <option value="Carlos">Carlos</option>
                                <option value="Gera">Gera</option>
                                <option value="Ricardo">Ricardo</option>
                                <option value="Mayra">Mayra</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Agregar Sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="modalModificar" tabindex="-1" role="dialog" aria-labelledby="modalModificarLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalModificarLabel">Modificar Sesión</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formModificarSesion">
                        <div class="form-group">
                            <label for="fechaSesion">Nueva Fecha</label>
                            <input type="date" id="fechaSesion" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="horaSesion">Nueva Hora</label>
                            <input type="time" id="horaSesion" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="instructorSesion">Instructor</label>
                            <select id="instructorSesion" class="form-control">
                                <option value="Carlos">Carlos</option>
                                <option value="Gera">Gera</option>
                                <option value="Ricardo">Ricardo</option>
                                <option value="Mayra">Mayra</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="../js/consultarSesiones.js"></script>
</body>

</html>