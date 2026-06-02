<?php
// modules/ventas/ventas.php
session_start();
if (empty($_SESSION['user_cedula'])) { header('Location: ../../login.php'); exit; }
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Ventas</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Ventas</h2>
    <div style="display:flex;gap:8px;margin-top:12px;">
      <a class="btn" href="venta_registrar.php">Registrar venta</a>
      <a class="btn" href="venta_buscar.php">Buscar venta</a>
      <a class="btn" href="../../dashboard.php">Volver</a>
    </div>
  </main>
</body></html>
