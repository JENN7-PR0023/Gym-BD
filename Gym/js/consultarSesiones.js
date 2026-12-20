document.addEventListener("DOMContentLoaded", function() {
    fetch('../php/consultarSesiones.php')
        .then(response => response.json())
        .then(data => {
            mostrarSesiones(data);
        })
        .catch(error => {
            console.error('Error al cargar las sesiones:', error);
        });
});

function mostrarSesiones(sesiones) {
    const sesionesTable = document.getElementById('sesionesTable');
    sesionesTable.innerHTML = '';

    if (sesiones.length > 0) {
        let table = `<table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Instructor</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>`;

        sesiones.forEach(sesion => {
            table += `<tr>
                        <td>${sesion.Id}</td>
                        <td>${sesion.Fecha}</td>
                        <td>${sesion.Hora}</td>
                        <td>${sesion.Instructor_nombre}</td>
                        <td>
                            <button class="btn m-1" onclick="eliminarSesion(${sesion.Id})">Eliminar</button>
                            <button class="btn m-1" onclick="abrirModalModificar(${sesion.Id}, '${sesion.Fecha}', '${sesion.Hora}', '${sesion.Instructor_nombre}')">Modificar</button>
                        </td>
                    </tr>`;
        });

        table += `</tbody></table>`;
        sesionesTable.innerHTML = table;
    } else {
        sesionesTable.innerHTML = '<p>No tienes sesiones registradas.</p>';
    }
}

function eliminarSesion(id) {
    if (confirm('¿Estás seguro de que deseas eliminar esta sesión?')) {
        fetch('../php/eliminarSesion.php', {
            method: 'POST',
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.ok) {
                alert('Sesión eliminada con éxito');
                location.reload();
            } else {
                alert('Hubo un error al eliminar la sesión');
            }
        })
        .catch(error => {
            console.error('Error al eliminar la sesión:', error);
        });
    }
}

function abrirModalModificar(id, fecha, hora, instructor) {
    $('#modalModificar').modal('show');

    document.getElementById('fechaSesion').value = fecha;
    document.getElementById('horaSesion').value = hora;
    document.getElementById('instructorSesion').value = instructor;

    const form = document.getElementById('formModificarSesion');
    form.onsubmit = function(event) {
        event.preventDefault();
        modificarSesion(id);
    };
}

function modificarSesion(id) {
    const nuevaFecha = document.getElementById('fechaSesion').value;
    const nuevaHora = document.getElementById('horaSesion').value;
    const nuevoInstructor = document.getElementById('instructorSesion').value;

    fetch('../php/modificarSesion.php', {
        method: 'POST',
        body: JSON.stringify({ id: id, fecha: nuevaFecha, hora: nuevaHora, instructor: nuevoInstructor })
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            alert('Sesión modificada con éxito');
            location.reload();
        } else {
            alert('Error al modificar la sesión');
        }
    })
    .catch(error => {
        console.error('Error al modificar la sesión:', error);
    });
}

function abrirModalAgregar() {
    $('#modalAgregar').modal('show');
}

const formAgregarSesion = document.getElementById('formAgregarSesion');
formAgregarSesion.onsubmit = function(event) {
    event.preventDefault();
    agregarSesion();
};

function agregarSesion() {
    const fecha = document.getElementById('fechaSesionAgregar').value;
    const hora = document.getElementById('horaSesionAgregar').value;
    const instructor = document.getElementById('instructorSesionAgregar').value;

    fetch('../php/agregarSesion.php', {
        method: 'POST',
        body: JSON.stringify({ fecha, hora, instructor })
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            alert('Sesión agregada con éxito');
            location.reload();
        } else {
            alert('Error al agregar la sesión');
        }
    })
    .catch(error => {
        console.error('Error al agregar la sesión:', error);
    });
}
