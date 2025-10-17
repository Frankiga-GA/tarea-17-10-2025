// Simulación de WebSocket con polling (lectura cada 5 segundos)
setInterval(function() {
    fetch('/Notify.php')
        .then(response => response.text())
        .then(data => {
            console.log('🔔 Notificaciones recibidas:');
            console.log(data);
            // Puedes agregar una alerta o actualizar el DOM aquí
        })
        .catch(err => console.error('Error al leer notificaciones:', err));
}, 5000); // Cada 5 segundos