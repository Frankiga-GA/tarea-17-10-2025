<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Averías Pendientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f5f6fa;font-family:'Segoe UI',sans-serif;}
    .card{margin-top:50px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,.1);}
  </style>
</head>
<body>
  <div class="container">
    <div class="card p-4">
      <h3 class="text-center mb-3">📋 Averías Pendientes</h3>
     <ul class="list-group" id="lista-averias">
  <?php foreach($averias as $a): ?>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    <div>
      <strong><?= esc($a['cliente']) ?></strong><br>
      <small class="text-muted"><?= esc($a['problema']) ?></small><br>
      <small class="text-secondary">
        🕒 <?= date('d/m/Y H:i', strtotime($a['fechahora'])) ?>
      </small>
    </div>
    <span class="badge bg-danger rounded-pill"><?= esc($a['status']) ?></span>
  </li>
  <?php endforeach; ?>
</ul>

<div class="text-center mt-4">
  <a href="<?= site_url('averias/registro') ?>" class="btn btn-primary px-4">
    ➕ Registrar Nueva Avería
  </a>
</div>

<script>
  const lista = document.getElementById('lista-averias');
  const socket = new WebSocket('ws://localhost:8081');

  socket.onopen = () => console.log("🟢 Conectado al servidor WebSocket");
  socket.onmessage = (e) => {
    const msg = JSON.parse(e.data);
    if (msg.type === 'nueva_averia') {
      const a = msg.data;
      const li = document.createElement('li');
      li.className = 'list-group-item d-flex justify-content-between align-items-center fade-in';
      li.innerHTML = `
        <div>
          <strong>${a.cliente}</strong><br>
          <small class="text-muted">${a.problema}</small><br>
          <small class="text-secondary">
            🕒 ${new Date(a.fechahora).toLocaleString('es-PE', {
              day: '2-digit', month: '2-digit', year: 'numeric',
              hour: '2-digit', minute: '2-digit'
            })}
          </small>
        </div>
        <span class="badge bg-danger rounded-pill">${a.status}</span>
      `;
      lista.prepend(li);
    }
  };
</script>

<style>
.fade-in {
  animation: fadeIn 0.3s ease-in;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(-5px);}
  to {opacity: 1; transform: translateY(0);}
}
.text-secondary {
  font-size: 0.85rem;
}
</style>

</body>
</html>
