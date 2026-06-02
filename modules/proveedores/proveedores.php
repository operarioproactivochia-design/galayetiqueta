<?php
// modules/proveedores/proveedores.php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"/><title>Proveedores</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Proveedores</h2>
    <div style="display:flex;gap:8px;margin-top:12px;">
      <a class="btn" href="proveedor_registrar.php">Registrar proveedor</a>
      <a class="btn" href="proveedor_buscar.php">Buscar proveedor</a>
      <a class="btn" href="../../dashboard.php">Volver</a>
    </div>
  </main>
</body></html>
