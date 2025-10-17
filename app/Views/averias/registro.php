<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registrar Avería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background:#f5f6fa;
      font-family:'Segoe UI', sans-serif;
    }
    .card {
      margin-top:50px;
      border-radius:16px;
      box-shadow:0 4px 12px rgba(0,0,0,.1);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card p-4">
      <h3 class="text-center mb-4">➕ Registrar Nueva Avería</h3>

      <!-- 🔔 Alerta de éxito -->
      <div id="alerta" class="alert alert-success text-center d-none" role="alert">
        ✅ Avería registrada correctamente
      </div>

      <form id="form-averia">
        <div class="mb-3">
          <label class="form-label">Cliente</label>
          <input type="text" name="cliente" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Descripción del Problema</label>
          <textarea name="problema" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Fecha y Hora del Reporte</label>
          <input type="datetime-local" name="fechahora" id="fechahora" class="form-control" required>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-success px-4">Guardar</button>
          <a href="<?= site_url('averias') ?>" class="btn btn-secondary px-4">Volver</a>
        </div>
      </form>
    </div>
  </div>

  <script>
    // 🕒 Establecer fecha actual por defecto
    const ahora = new Date();
    document.getElementById('fechahora').value = ahora.toISOString().slice(0,16);

    // 💾 Enviar formulario vía AJAX sin recargar
    document.getElementById('form-averia').addEventListener('submit', async (e) => {
      e.preventDefault();

      const formData = new FormData(e.target);
      const response = await fetch('<?= site_url('averias/guardar') ?>', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();
      const alerta = document.getElementById('alerta');

      if (result.status === 'ok') {
        // ✅ Mostrar alerta visual
        alerta.classList.remove('d-none');
        alerta.classList.add('show');

        // 🧹 Limpiar formulario y mantener en la misma página
        e.target.reset();

        // 🕓 Ocultar alerta después de 2 segundos
        setTimeout(() => {
          alerta.classList.add('d-none');
        }, 2000);

      } else {
        alert('❌ ' + (result.message || 'Error al guardar'));
      }
    });
  </script>
</body>
</html>
