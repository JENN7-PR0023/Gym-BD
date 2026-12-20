const formularioSesion = document.getElementById('FormularioSesion');
formularioSesion.addEventListener('submit', (e) => {
    e.preventDefault();

    const datos = new FormData(formularioSesion);

    fetch('../php/sesion.php', {
        method: 'POST',
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        if (data[0].clave === 'error') {
            alert(data[0].nombre);
        } else if (data[0].clave === 'ok') {
            alert('Inicio de sesión exitoso');
            location.href = '../index.php';
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
