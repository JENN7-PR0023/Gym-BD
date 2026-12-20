const formularioRegistro = document.getElementById('FormularioRegistro');
formularioRegistro.addEventListener('submit', (e) => {
    e.preventDefault();

    let contrasena = document.getElementById('Contrasena').value;
    let confirmarContrasena = document.getElementById('ConfirmarContrasena').value;

    if (contrasena !== confirmarContrasena) {
        alert("Las contraseñas no coinciden.");
        return;
    }

    const datos = new FormData(formularioRegistro);

    fetch('../php/registro.php', {
        method: 'POST',
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        if (data[0].clave === 'error') {
            alert(data[0].nombre);
        } else if (data[0].clave === 'ok') {
            alert('Usuario registrado correctamente');
            location.href = '../paginas/inicioSesion.php';
            formularioRegistro.reset();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
