<?php
// modules/productos/productos.php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Productos / Stock</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Stock / Productos</h2>
    <div style="display:flex;gap:8px;margin-top:12px;">
      <a class="btn" href="producto_registrar.php">Registrar producto</a>
      <a class="btn" href="producto_buscar.php">Buscar producto</a>
      <a class="btn" href="../../dashboard.php">Volver</a>
    </div>
  </main>
</body></html>
